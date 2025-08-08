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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->string('filename'); // Nom du fichier
            $table->string('original_name'); // Nom original du fichier
            $table->string('path'); // Chemin de stockage
            $table->string('mime_type'); // Type MIME de l'image
            $table->integer('size'); // Taille du fichier en bytes
            $table->integer('width')->nullable(); // Largeur de l'image
            $table->integer('height')->nullable(); // Hauteur de l'image
            $table->string('alt_text')->nullable(); // Texte alternatif
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
