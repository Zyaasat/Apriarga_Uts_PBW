<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('tanggapans');
    }

    public function down(): void
    {
        Schema::create('tanggapans', function (Blueprint $table) {
            $table->id();
            $table->text('tanggapan');
            $table->foreignId('aduan_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }
};