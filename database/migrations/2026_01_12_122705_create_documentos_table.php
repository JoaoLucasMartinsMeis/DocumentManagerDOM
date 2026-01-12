<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_documento');
            $table->date('data_documento');
            $table->string('localizacao_fisica')->nullable();
            $table->string('arquivo_path');
            
            $table->foreignId('categoria_id')
                  ->constrained('categorias')
                  ->onDelete('restrict');

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('restrict');

            $table->timestamps();
        });
    }
 
    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
