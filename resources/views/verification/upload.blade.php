@extends('layouts.app')

@section('title', 'Verify Identity - NHL IceShares')

@section('content')
    <div class="max-w-2xl mx-auto py-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 text-center">Identity Verification</h1>

        <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            @if(Auth::user()->id_status == 'pending' || Auth::user()->kyc_status == 'in_review')
                <div class="text-center py-10">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-500/10 mb-4">
                        <svg class="h-8 w-8 text-yellow-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Verification Under Review</h2>
                    <p class="text-gray-600">
                        Thank you for submitting your documents. Our compliance team is currently reviewing your ID.<br>
                        This process usually takes 24-48 hours. You will be notified once approved.
                    </p>
                    <div class="mt-8">
                        <a href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                            class="text-blue-400 hover:text-blue-300 text-sm">Sign Out</a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    </div>
                </div>
            @else
                <p class="text-gray-600 text-center mb-8">
                    To comply with regulations and ensure security, please upload a valid government-issued ID and take a
                    selfie.
                </p>

                @if (session('status'))
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 p-4 rounded-md mb-6 text-sm font-bold">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('warning'))
                    <div class="bg-amber-50 border border-amber-200 text-amber-900 p-4 rounded-md mb-6 text-sm font-bold">
                        {{ session('warning') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-md mb-6 text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('verification.upload') }}" enctype="multipart/form-data"
                    id="verification-form">
                    @csrf

                    <!-- Method Selection -->
                    <div class="mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-4">Select Verification Method</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" name="method" value="id" class="peer sr-only" checked>
                                <div
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-center hover:bg-gray-100 peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:text-gray-900 transition">
                                    <div class="font-bold">Upload ID</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="method" value="selfie" class="peer sr-only">
                                <div
                                    class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-center hover:bg-gray-100 peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:text-gray-900 transition">
                                    <div class="font-bold">Take Selfie</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- ID Upload Section -->
                    <div id="section-id" class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Government ID Type</label>
                            <select name="doc_type" id="doc_type_input"
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                                <option value="passport">Passport</option>
                                <option value="driver_license">Driver's License</option>
                                <option value="national_id">National ID Card</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Upload Government ID</label>
                            <input type="file" name="document" id="document_input" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-gray-600
                                                        file:mr-4 file:py-2 file:px-4
                                                        file:rounded-md file:border-0
                                                        file:text-sm file:font-bold
                                                        file:bg-primary file:text-gray-900
                                                        hover:file:bg-primary-hover transition">
                            <p class="mt-2 text-xs text-gray-500">Max file size: 5MB</p>
                        </div>
                    </div>

                    <!-- Selfie Section -->
                    <div id="section-selfie" class="hidden mb-8">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Take a Selfie</label>

                        <!-- Camera UI Container -->
                        <div id="camera-container" class="space-y-4">
                            <!-- Helper Text -->
                            <p class="text-xs text-gray-500">Please allow camera access when prompted.</p>

                            <!-- Video Preview -->
                            <div class="relative bg-black rounded-lg overflow-hidden aspect-video hidden" id="video-wrapper">
                                <video id="camera-stream" autoplay playsinline class="w-full h-full object-cover"></video>
                                <canvas id="camera-canvas" class="hidden"></canvas>
                            </div>

                            <!-- Capture Result -->
                            <div id="capture-result"
                                class="hidden relative rounded-lg overflow-hidden aspect-video border-2 border-green-500">
                                <img id="captured-image" class="w-full h-full object-cover">
                                <button type="button" id="retake-btn"
                                    class="absolute bottom-4 right-4 bg-red-600 text-white px-3 py-1 rounded text-xs shadow">Retake</button>
                            </div>

                            <!-- Controls -->
                            <div class="flex gap-4">
                                <button type="button" id="start-camera-btn"
                                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 py-2 px-4 rounded text-sm transition font-bold border border-gray-200">
                                    Open Camera
                                </button>
                                <button type="button" id="snap-btn"
                                    class="hidden flex-1 bg-primary hover:bg-primary-hover text-gray-900 py-2 px-4 rounded text-sm transition font-bold">
                                    Snap Photo
                                </button>
                            </div>

                            <!-- Hidden Input for Form Submission -->
                            <input type="file" name="selfie" id="selfie-file-input" class="hidden">
                            <!-- Visible Input as Fallback/Confirmation -->
                            <p id="file-name-display" class="text-xs text-green-400 mt-2 hidden">Snapshot ready for upload.</p>
                        </div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            // Method Toggle Logic
                            const radios = document.getElementsByName('method');
                            const sectionId = document.getElementById('section-id');
                            const sectionSelfie = document.getElementById('section-selfie');
                            const docTypeInput = document.getElementById('doc_type_input');
                            const docInput = document.getElementById('document_input');
                            const selfieInput = document.getElementById('selfie-file-input'); // Fixed ID reference

                            function updateRequired() {
                                if (document.querySelector('input[name="method"][value="id"]').checked) {
                                    sectionId.classList.remove('hidden');
                                    sectionSelfie.classList.add('hidden');

                                    docTypeInput.required = true;
                                    docInput.required = true;
                                    selfieInput.required = false;
                                    selfieInput.value = ''; // Clear selfie if switching back
                                } else {
                                    sectionId.classList.add('hidden');
                                    sectionSelfie.classList.remove('hidden');

                                    docTypeInput.required = false;
                                    docInput.required = false;
                                    // Don't enforce required on selfie input immediately to allow JS handling, 
                                    // but form submission will fail if empty due to backend validation? 
                                    // No, backend allows one. But strict frontend validation helps.
                                    selfieInput.required = true;
                                    docInput.value = ''; // Clear doc if switching
                                }
                            }

                            radios.forEach(radio => radio.addEventListener('change', updateRequired));
                            updateRequired(); // Init

                            // Camera Logic
                            const startBtn = document.getElementById('start-camera-btn');
                            const snapBtn = document.getElementById('snap-btn');
                            const retakeBtn = document.getElementById('retake-btn');
                            const video = document.getElementById('camera-stream');
                            const videoWrapper = document.getElementById('video-wrapper');
                            const canvas = document.getElementById('camera-canvas');
                            const resultContainer = document.getElementById('capture-result');
                            const capturedImage = document.getElementById('captured-image');
                            const fileNameDisplay = document.getElementById('file-name-display');

                            let stream = null;

                            // 1. Start Camera
                            startBtn.addEventListener('click', async () => {
                                try {
                                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                                    video.srcObject = stream;
                                    videoWrapper.classList.remove('hidden');
                                    startBtn.classList.add('hidden');
                                    snapBtn.classList.remove('hidden');
                                } catch (err) {
                                    alert('Could not access camera. Please check permissions or upload a file manually.');
                                    // Fallback: Show standard file input if camera fails
                                    selfieInput.classList.remove('hidden');
                                    startBtn.classList.add('hidden');
                                }
                            });

                            // 2. Snap Photo
                            snapBtn.addEventListener('click', () => {
                                canvas.width = video.videoWidth;
                                canvas.height = video.videoHeight;
                                canvas.getContext('2d').drawImage(video, 0, 0);

                                // Convert to Blob/File
                                canvas.toBlob((blob) => {
                                    const file = new File([blob], "selfie.jpg", { type: "image/jpeg" });

                                    // Use DataTransfer to simulate file selection
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    selfieInput.files = dataTransfer.files;

                                    // Create preview URL
                                    capturedImage.src = URL.createObjectURL(blob);

                                    // UI State: Show Result, Hide Video
                                    videoWrapper.classList.add('hidden');
                                    snapBtn.classList.add('hidden');
                                    resultContainer.classList.remove('hidden');
                                    fileNameDisplay.classList.remove('hidden');

                                    // Stop Stream
                                    stopStream();
                                }, 'image/jpeg', 0.85);
                            });

                            // 3. Retake
                            retakeBtn.addEventListener('click', () => {
                                resultContainer.classList.add('hidden');
                                fileNameDisplay.classList.add('hidden');
                                selfieInput.value = ''; // Clear input
                                startBtn.click(); // Restart camera
                            });

                            function stopStream() {
                                if (stream) {
                                    stream.getTracks().forEach(track => track.stop());
                                }
                            }
                        });
                    </script>

                    <button type="submit" class="btn btn-primary w-full">Submit for Review</button>
                </form>
            @endif
        </div>
    </div>
@endsection