<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('product_packagings')) {
            Schema::create('product_packagings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
                $table->string('name');
                $table->decimal('price', 12, 2);
                $table->integer('multiplier_qty')->default(1);
                $table->boolean('is_default')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('cart_items', 'product_packaging_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->foreignId('product_packaging_id')->nullable()->constrained('product_packagings')->onDelete('set null')->after('product_id');
                $table->string('packaging_name')->nullable()->after('product_packaging_id');
            });
        }

        if (!Schema::hasColumn('order_items', 'product_packaging_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreignId('product_packaging_id')->nullable()->constrained('product_packagings')->onDelete('set null')->after('product_id');
                $table->string('packaging_name')->nullable()->after('product_packaging_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'product_packaging_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropForeign(['product_packaging_id']);
                $table->dropColumn(['product_packaging_id', 'packaging_name']);
            });
        }

        if (Schema::hasColumn('cart_items', 'product_packaging_id')) {
            Schema::table('cart_items', function (Blueprint $table) {
                $table->dropForeign(['product_packaging_id']);
                $table->dropColumn(['product_packaging_id', 'packaging_name']);
            });
        }

        Schema::dropIfExists('product_packagings');
    }
};
