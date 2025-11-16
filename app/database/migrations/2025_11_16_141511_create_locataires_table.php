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
        Schema::create('locataires', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
             $table->string('nom');
            $table->string('prenom');
            $table->string('email');
            $table->string('telephone');
            $table->text('adresse');
            $table->string('nationalite');
            $table->string('numero_piece');
            $table->date('date_delivrance');
            $table->date('date_expiration');
            $table->string('profession');
            $table->decimal('revenu_mensuel');
            $table->string('garant_nom');
            $table->string('garant_prenom');
            $table->string('garant_telephone');
            $table->text('garant_adresse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locataires');
    }
};
