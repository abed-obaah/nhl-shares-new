<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // USERS
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->string('email')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone')->nullable();
            $table->string('team_preference')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('kyc_status')->default('pending'); // pending|in_review|approved|rejected
            $table->boolean('is_active')->default(true);
            $table->string('password')->nullable(); // Merged from auth_credentials for standard Auth simplified
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // ADMIN USERS
        Schema::create('admin_users', function (Blueprint $table) {
            $table->uuid('admin_user_id')->primary();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role'); // superadmin, compliance, ops
            $table->timestamps();
        });

        // AUTH CREDENTIALS (for 2FA/Security Metadata if needed separately, simplified mostly into users)
        Schema::create('auth_credentials', function (Blueprint $table) {
            $table->uuid('user_id')->primary();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            // password_hash moved to users for standard compatibility or kept here?
            // Let's keep extra security fields here.
            $table->boolean('twofa_enabled')->default(false);
            $table->text('twofa_secret')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->integer('failed_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
        });

        // KYC PROFILES
        Schema::create('kyc_profiles', function (Blueprint $table) {
            $table->uuid('kyc_id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('provider')->nullable();
            $table->string('status')->default('pending');
            $table->text('status_reason')->nullable();
            $table->uuid('reviewed_by')->nullable();
            //$table->foreign('reviewed_by')->references('admin_user_id')->on('admin_users'); // Circle dep risk if not careful, leave for now
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // DOCUMENTS
        Schema::create('documents', function (Blueprint $table) {
            $table->uuid('document_id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('doc_type');
            $table->text('storage_url');
            $table->string('mime_type')->nullable();
            $table->string('status')->default('uploaded');
            $table->uuid('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // WALLETS
        Schema::create('wallets', function (Blueprint $table) {
            $table->uuid('wallet_id')->primary();
            $table->uuid('user_id')->unique();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->decimal('available', 38, 8)->default(0);
            $table->decimal('invested', 38, 8)->default(0);
            // total is generated in SQL but Laravel migrations handling generated columns is driver specific.
            // We will just calculate it or use stored accessor. SQLite supports generated columns in newer versions.
            // $table->decimal('total', 38, 8)->virtualAs('available + invested'); // SQLite support depends on version.
            // Let's just make it a column updated by logic for broad compat if unsure.
            $table->decimal('total', 38, 8)->default(0);
            $table->timestamps();
        });

        // ASSET CATEGORIES
        Schema::create('asset_categories', function (Blueprint $table) {
            $table->uuid('category_id')->primary();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('tagline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ASSETS
        Schema::create('assets', function (Blueprint $table) {
            $table->uuid('asset_id')->primary();
            $table->uuid('category_id');
            $table->foreign('category_id')->references('category_id')->on('asset_categories');
            $table->string('name');
            $table->string('season');
            $table->date('game_date')->nullable();
            $table->decimal('initial_price', 38, 8);
            $table->bigInteger('total_shares');
            $table->bigInteger('shares_available');
            $table->string('status')->default('listed');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        // POSITIONS
        Schema::create('positions', function (Blueprint $table) {
            $table->uuid('position_id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->uuid('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets');
            $table->bigInteger('quantity');
            $table->decimal('cost_basis', 38, 8);
            $table->timestamps();
        });

        // ORDERS
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('order_id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->uuid('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets');
            $table->string('side'); // buy|sell
            $table->bigInteger('quantity');
            $table->decimal('limit_price', 38, 8)->nullable();
            $table->string('status')->default('created');
            $table->bigInteger('filled_quantity')->default(0);
            $table->timestamps();
        });

        // FILLS
        Schema::create('fills', function (Blueprint $table) {
            $table->uuid('fill_id')->primary();
            $table->uuid('order_id');
            $table->foreign('order_id')->references('order_id')->on('orders')->onDelete('cascade');
            $table->uuid('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets');
            $table->decimal('price', 38, 8);
            $table->bigInteger('quantity');
            $table->timestamps();
        });

        // TRANSACTIONS
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('tx_id')->primary();
            $table->uuid('user_id');
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('tx_type'); // deposit|withdrawal|buy|sell
            $table->decimal('amount', 38, 8);
            $table->string('currency')->default('XRP');
            $table->string('status');
            $table->uuid('related_order_id')->nullable();
            $table->string('external_ref')->nullable();
            $table->timestamps();
        });

        // LEDGER ENTRIES
        Schema::create('ledger_entries', function (Blueprint $table) {
            $table->uuid('entry_id')->primary();
            $table->uuid('tx_id');
            $table->foreign('tx_id')->references('tx_id')->on('transactions')->onDelete('cascade');
            $table->uuid('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('account'); // wallet_available, wallet_invested, fees, revenue_nhl, revenue_user
            $table->decimal('debit', 38, 8)->default(0);
            $table->decimal('credit', 38, 8)->default(0);
            $table->timestamps();
        });

        // PRICING TICKS
        Schema::create('pricing_ticks', function (Blueprint $table) {
            $table->uuid('tick_id')->primary();
            $table->uuid('asset_id');
            $table->foreign('asset_id')->references('asset_id')->on('assets');
            $table->decimal('price', 38, 8);
            $table->string('source');
            $table->timestamp('observed_at');
        });

        // NOTIFICATIONS
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('notification_id')->primary();
            $table->uuid('user_id')->nullable();
            $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        // AUDIT LOGS
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('audit_id')->primary();
            $table->uuid('actor_admin_id')->nullable();
            $table->foreign('actor_admin_id')->references('admin_user_id')->on('admin_users');
            $table->uuid('actor_user_id')->nullable();
            $table->foreign('actor_user_id')->references('user_id')->on('users');
            $table->string('action');
            $table->string('target_table')->nullable();
            $table->uuid('target_id')->nullable();
            $table->json('diff')->nullable();
            $table->timestamps();
        });

        // SESSIONS (Standard Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->uuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('pricing_ticks');
        Schema::dropIfExists('ledger_entries');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('fills');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('asset_categories');
        Schema::dropIfExists('wallets');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('kyc_profiles');
        Schema::dropIfExists('auth_credentials');
        Schema::dropIfExists('admin_users');
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
    }
};
