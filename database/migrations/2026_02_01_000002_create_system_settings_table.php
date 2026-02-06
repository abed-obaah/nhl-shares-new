<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed initial setting for XRP link
        DB::table('system_settings')->insert([
            'key' => 'xrp_price_link',
            'value' => 'https://api.coingecko.com/api/v3/simple/price?ids=ripple&vs_currencies=usd',
            'description' => 'API Endpoint or Link to fetch live XRP price.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
