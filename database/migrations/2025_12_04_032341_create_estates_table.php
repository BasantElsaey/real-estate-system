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
        Schema::create('estates', function (Blueprint $table) {
            $table->id();
             $table->string('title');
            $table->decimal('price',15,2);
            $table->enum('type',['rent','sale']);
            $table->string('image');
            $table->json('images')->nullable();
            $table->string('location');
            $table->decimal('area',10,2);
            $table->tinyInteger('bedrooms');
            $table->tinyInteger('bathrooms');
            $table->text('description')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean(column: 'active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estates');
    }
};
