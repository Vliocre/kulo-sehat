<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_withdrawal_requests', function (Blueprint $table) {
            $table->string('proof_path')->nullable()->after('admin_note');
            $table->timestamp('paid_at')->nullable()->after('processed_at');
        });
    }

    public function down(): void
    {
        Schema::table('doctor_withdrawal_requests', function (Blueprint $table) {
            $table->dropColumn(['proof_path', 'paid_at']);
        });
    }
};
