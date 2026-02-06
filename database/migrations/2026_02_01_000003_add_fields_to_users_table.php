<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false);
            }
            if (!Schema::hasColumn('users', 'id_card_path')) {
                $table->string('id_card_path')->nullable();
            }
            if (!Schema::hasColumn('users', 'id_status')) {
                $table->string('id_status')->default('none'); // none, pending, approved, rejected
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['two_factor_enabled', 'id_card_path', 'id_status']);
        });
    }
};
