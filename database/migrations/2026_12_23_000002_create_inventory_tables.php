<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // A category that still has products cannot be deleted
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('sku', 50)->unique();
            $table->string('name');
            $table->string('image')->nullable();           // file path
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('stock_qty')->default(0); // never negative
            $table->unsignedInteger('min_stock')->default(5); // low-stock alert
            $table->timestamps();
            $table->softDeletes(); // "delete" hides the product but keeps history
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id')->constrained(); // who sold it
            $table->decimal('subtotal', 12, 2);
            $table->decimal('vat_rate', 5, 2);           // percent, e.g. 10.00
            $table->decimal('vat_amount', 12, 2);
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained();
            // Copies of name and price, so old receipts never change
            $table->string('product_name');
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('qty');
            $table->decimal('line_total', 12, 2);
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('order_id')->nullable()->constrained(); // sales only
            $table->enum('type', ['in', 'out', 'adjust']);
            $table->integer('qty');                  // signed: +10 added, -2 removed
            $table->unsignedInteger('stock_after');  // balance after the change
            $table->string('supplier')->nullable();
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop children before parents
        foreach (['stock_movements', 'order_items', 'orders', 'products', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
