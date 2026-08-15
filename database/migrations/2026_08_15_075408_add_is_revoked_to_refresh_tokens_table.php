<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('refresh_tokens', function (Blueprint $table) {
            $table->boolean('is_revoked')->default(false)->after('expires_at');
            $table->string('ip_address', 45)->nullable()->after('is_revoked');
            $table->text('user_agent')->nullable()->after('ip_address');
            $table->string('device_id')->nullable()->after('user_agent');
        });
    }

    public function down(): void
    {
        Schema::table('refresh_tokens', function (Blueprint $table) {
            $table->dropColumn(['is_revoked', 'ip_address', 'user_agent', 'device_id']);
        });
    }
};
