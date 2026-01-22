<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDiscountColumnsToDiscountsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, check if discounts table exists
        if (!Schema::hasTable('discounts')) {
            Schema::create('discounts', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('vendor_id');
                $table->string('code')->unique();
                $table->string('name');
                $table->text('description')->nullable();
                $table->enum('type', ['percentage', 'fixed', 'free_shipping']);
                $table->decimal('value', 10, 2)->nullable();
                $table->decimal('max_discount', 10, 2)->nullable();
                $table->decimal('min_order_amount', 10, 2)->nullable();
                $table->dateTime('start_date');
                $table->dateTime('end_date');
                $table->integer('usage_limit')->nullable();
                $table->integer('used_count')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                
                $table->foreign('vendor_id')->references('id')->on('users')->onDelete('cascade');
            });
        } else {
            // Add missing columns to existing table
            Schema::table('discounts', function (Blueprint $table) {
                // Check if columns exist before adding them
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Since you're adding columns, only drop them if they exist
        Schema::table('discounts', function (Blueprint $table) {
            $columnsToDrop = [
                'code', 'name', 'description', 'type', 'value',
                'max_discount', 'min_order_amount', 'start_date',
                'end_date', 'usage_limit', 'used_count', 'is_active'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('discounts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}