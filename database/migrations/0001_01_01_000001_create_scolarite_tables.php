<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nom');
            $table->decimal('coefficient', 4, 1)->default(1);
            $table->timestamps();
        });

        // Affectation d'un professeur à un module pour une classe
        Schema::create('enseignements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('professeur_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('classe_id')->constrained('classes')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['professeur_id', 'classe_id', 'module_id']);
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('professeur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type_evaluation')->default('Devoir');
            $table->decimal('valeur', 4, 2);                // note sur 20
            $table->decimal('coefficient', 4, 1)->default(1);
            $table->date('date_evaluation');
            $table->string('commentaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
        Schema::dropIfExists('enseignements');
        Schema::dropIfExists('modules');
    }
};
