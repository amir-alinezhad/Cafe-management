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
        Schema::create('second_products', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('unit');
            $table->float('quantity');
            $table->decimal('price', 10, 2)->nullable();
            $table->string('type');
            $table->float('min_stock');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('status_id');

            $table->foreign('status_id')
                ->references('id')
                ->on('statuses')
                ->onDelete('cascade');

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_products');
    }
};
