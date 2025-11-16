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
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
             $table->string('nom proprietaire');
            $table->string('nom bien');
            $table->string('address');
            $table->decimal('nombre appartements');
            $table->integer('nombre de pieces');
            $table->integer('surface');
            $table->text('description');
            $table->boolean('occupation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biens');
    }
};
