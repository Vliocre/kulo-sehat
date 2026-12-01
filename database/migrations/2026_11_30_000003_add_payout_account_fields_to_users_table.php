<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_withdrawal_requests', function (Blueprint $table) {
            $table->string('payout_method', 30)->nullable()->after('amount');
            $table->string('payout_provider', 100)->nullable()->after('payout_method');
            $table->string('payout_account_number', 100)->nullable()->after('payout_provider');
        });
    }

    public function down(): void
    {
        Schema::table('doctor_withdrawal_requests', function (Blueprint $table) {
            $table->dropColumn([
                'payout_method',
                'payout_provider',
                'payout_account_number',
            ]);
        });
    }
};
