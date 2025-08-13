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
        Schema::table('carts', function (Blueprint $table) {
            if (!Schema::hasColumn('carts', 'coupon_id')) {
                $table->foreignId('coupon_id')->nullable()->constrained()->onDelete('set null');
            }
            if (!Schema::hasColumn('carts', 'coupon_num')) {
                $table->string('coupon_num')->nullable();
            }
            if (!Schema::hasColumn('carts', 'coupon_type')) {
                $table->string('coupon_type')->nullable(); // 'ratio' or 'number'
            }
            if (!Schema::hasColumn('carts', 'coupon_value')) {
                $table->decimal('coupon_value', 9, 2)->nullable(); // The discount value
            }
            if (!Schema::hasColumn('carts', 'coupon_amount')) {
                $table->decimal('coupon_amount', 9, 2)->default(0); // The actual discount amount applied
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'coupon_id')) {
                $table->dropForeign(['coupon_id']);
                $table->dropColumn('coupon_id');
            }
            if (Schema::hasColumn('carts', 'coupon_num')) {
                $table->dropColumn('coupon_num');
            }
            if (Schema::hasColumn('carts', 'coupon_type')) {
                $table->dropColumn('coupon_type');
            }
            if (Schema::hasColumn('carts', 'coupon_value')) {
                $table->dropColumn('coupon_value');
            }
            if (Schema::hasColumn('carts', 'coupon_amount')) {
                $table->dropColumn('coupon_amount');
            }
        });
    }
};
