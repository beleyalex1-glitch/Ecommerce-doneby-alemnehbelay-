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
        Schema::table('discounts', function (Blueprint $table) {
            // Check if column exists before adding
            if (!Schema::hasColumn('discounts', 'code')) {
                $table->string('code')->unique()->after('id');
            }
            if (!Schema::hasColumn('discounts', 'name')) {
                $table->string('name')->after('code');
            }
            if (!Schema::hasColumn('discounts', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (!Schema::hasColumn('discounts', 'type')) {
                $table->enum('type', ['percentage', 'fixed', 'free_shipping'])->after('description');
            }
            if (!Schema::hasColumn('discounts', 'value')) {
                $table->decimal('value', 10, 2)->nullable()->after('type');
            }
            if (!Schema::hasColumn('discounts', 'max_discount')) {
                $table->decimal('max_discount', 10, 2)->nullable()->after('value');
            }
            if (!Schema::hasColumn('discounts', 'min_order_amount')) {
                $table->decimal('min_order_amount', 10, 2)->nullable()->after('max_discount');
            }
            if (!Schema::hasColumn('discounts', 'start_date')) {
                $table->dateTime('start_date')->after('min_order_amount');
            }
            if (!Schema::hasColumn('discounts', 'end_date')) {
                $table->dateTime('end_date')->after('start_date');
            }
            if (!Schema::hasColumn('discounts', 'usage_limit')) {
                $table->integer('usage_limit')->nullable()->after('end_date');
            }
            if (!Schema::hasColumn('discounts', 'used_count')) {
                $table->integer('used_count')->default(0)->after('usage_limit');
            }
            if (!Schema::hasColumn('discounts', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('used_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            // Drop columns if they exist
            $columns = [
                'code', 'name', 'description', 'type', 'value',
                'max_discount', 'min_order_amount', 'start_date',
                'end_date', 'usage_limit', 'used_count', 'is_active'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('discounts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};