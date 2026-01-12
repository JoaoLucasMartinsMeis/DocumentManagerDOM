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

            $table->foreignId('documento_id')
                ->constrained('documentos')
                ->onDelete('cascade');

            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('restrict');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versoes');
    }
};
