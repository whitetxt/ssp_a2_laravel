<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pizza', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->text('name')->unique();
            $table->text('description');
            $table->decimal('small_price');
            $table->decimal('medium_price');
            $table->decimal('large_price');
            $table->foreignId('category_id');
            $table->foreign('category_id')->references('id')->on('category');
            $table->text('image_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pizza');
    }
};
