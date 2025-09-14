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
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->string('item_name', 100);
            $table->integer('category_id'); // Sementara integer dulu, nanti bisa foreign key
            $table->decimal('price_per_day', 10, 2);
            $table->integer('stock')->default(0);
            $table->text('description')->nullable();
            $table->string('item_photo')->nullable();
            $table->integer('created_by'); // Sementara integer dulu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
