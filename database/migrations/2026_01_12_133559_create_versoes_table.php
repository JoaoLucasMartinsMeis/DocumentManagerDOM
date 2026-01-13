<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('versoes', function (Blueprint $table) {
            $table->id();
            $table->string('arquivo_path');
            $table->integer('numero_versao');
            $table->string('observacoes')->nullable();
            $table->unsignedBigInteger('tamanho')->nullable();
            $table->string('mime_type');

            $table->foreignId('documento_id')
                ->constrained()
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            $table->timestamps();

            $table->index('documento_id');
            $table->index('numero_versao');
            $table->unique(['documento_id', 'numero_versao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versoes');
    }
};
