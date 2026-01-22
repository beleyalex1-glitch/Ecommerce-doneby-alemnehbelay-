<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
      Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->text('description')->nullable();
    $table->decimal('price', 10, 2);
    $table->decimal('sale_price', 10, 2)->nullable();
    $table->integer('stock_quantity')->default(0); // ✅ ADD THIS
    $table->string('sku')->nullable();
    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->enum('status', ['active', 'inactive'])->default('active');
    $table->boolean('is_featured')->default(false);
    $table->json('images')->nullable();
    $table->string('slug')->unique();
    $table->timestamps();
});

    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            // Remove added columns if needed
            $columns = ['sale_price', 'stock_quantity', 'sku', 'category_id', 'is_featured', 'images', 'slug'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
            
            // Drop foreign key
            if (Schema::hasColumn('products', 'category_id')) {
                $table->dropForeign(['category_id']);
            }
        });
    }
};