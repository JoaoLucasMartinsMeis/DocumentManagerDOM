<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome_documento');
            $table->date('data_documento');
            $table->string('localizacao_fisica')->nullable();
            $table->string('arquivo_path');
            $table->string('mime_type');
            $table->unsignedBigInteger('tamanho')->nullable();

            $table->foreignId('categoria_id')->nullable()
                ->constrained()
                ->onDelete('set null');


            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps();

            $table->index('nome_documento');
            $table->index('data_documento');
            $table->index('created_at');
            $table->index('categoria_id');

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentos');
    }
};
