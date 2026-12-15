<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // null means the coupon can be used any number of times.
            $table->unsignedInteger('max_uses')->nullable()->after('cart_value');
            $table->unsignedInteger('used_count')->default(0)->after('max_uses');
            $table->boolean('one_per_customer')->default(false)->after('used_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['max_uses', 'used_count', 'one_per_customer']);
        });
    }
};
