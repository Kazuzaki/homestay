<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('payment_type', ['50_percent', '100_percent'])
                  ->default('50_percent')
                  ->after('payment_method')
                  ->comment('Loại thanh toán: 50% (đặt cọc) hoặc 100% (toàn bộ)');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('payment_type');
        });
    }
};