<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('total_amount', 20, 2)->default(0)->change();
        });

        Schema::table('purchase_details', function (Blueprint $table) {
            $table->decimal('buy_price', 20, 2)->change();
            $table->decimal('subtotal', 20, 2)->change();
        });
    }

    public function down(): void
    {
        Schema::table('purchase_details', function (Blueprint $table) {
            $table->decimal('buy_price', 12, 2)->change();
            $table->decimal('subtotal', 14, 2)->change();
        });

        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('total_amount', 14, 2)->default(0)->change();
        });
    }
};
