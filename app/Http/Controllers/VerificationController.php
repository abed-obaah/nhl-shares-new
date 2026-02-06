<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\Document;
use App\Models\KycProfile;

class VerificationController extends Controller
{
    public function showNotice()
    {
        return view('verification.notice');
    }

    public function verify(Request $request)
    {
        // Mock verification link handling
        // in real app this checks signed URL
        $request->user()->markEmailAsVerified();

        // Send Welcome Email
        \Illuminate\Support\Facades\Mail::to($request->user())->send(new \App\Mail\WelcomeEmail($request->user()));

        return redirect()->route('dashboard');
    }

    public function showUpload()
    {
        return view('verification.upload');
    }

    public function upload(Request $request)
    {
        // Debug logging (optional, keeping for now)
        \Illuminate\Support\Facades\Log::info('Upload Request Data:', $request->all());
        \Illuminate\Support\Facades\Log::info('Upload Files:', $request->allFiles());

        $request->validate([
            'doc_type' => 'required_with:document|string|nullable',
            'document' => 'required_without:selfie|file|mimes:jpeg,png,pdf|max:5120',
            'selfie' => 'required_without:document|file|mimes:jpeg,png|max:5120',
        ]);

        // Handle Document Upload
        if ($request->hasFile('document')) {
            $path = $request->file('document')->store('documents', 'local');
            Document::create([
                'document_id' => (string) Str::uuid(),
                'user_id' => Auth::id(),
                'doc_type' => $request->doc_type,
                'storage_url' => $path,
                'mime_type' => $request->file('document')->getMimeType(),
                'status' => 'uploaded',
            ]);
        }

        // Handle Selfie Upload
        if ($request->hasFile('selfie')) {
            $selfiePath = $request->file('selfie')->store('documents', 'local');
            Document::create([
                'document_id' => (string) Str::uuid(),
                'user_id' => Auth::id(),
                'doc_type' => 'selfie',
                'storage_url' => $selfiePath,
                'mime_type' => $request->file('selfie')->getMimeType(),
                'status' => 'uploaded',
            ]);
        }

        // Update User or create KYC profile to 'in_review'
        $user = Auth::user();
        $user->kyc_status = 'in_review';
        $user->id_status = 'pending'; // Added for sync
        $user->save();

        // Ensure KYC profile exists
        KycProfile::firstOrCreate(
            ['user_id' => $user->user_id],
            [
                'kyc_id' => (string) Str::uuid(),
                'status' => 'in_review',
            ]
        );

        // Notify Admin
        try {
            $adminEmail = env('ADMIN_EMAIL', 'admin@nhliceshares.com');
            \Illuminate\Support\Facades\Mail::to($adminEmail)->send(new \App\Mail\AdminNotification(
                "KYC submitted: {$user->email}",
                "Review and approve or reject. Uploaded docs in Admin > Approvals."
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to notify admin of KYC submission: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('status', 'Document uploaded successfully. Verification in progress.');
    }
}
