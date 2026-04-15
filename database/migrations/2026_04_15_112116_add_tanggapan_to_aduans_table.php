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
    Schema::table('aduans', function (Blueprint $table) {
        $table->text('tanggapan')->nullable();
        $table->string('status')->default('diproses');
    });
}

public function down(): void
{
    Schema::table('aduans', function (Blueprint $table) {
        $table->dropColumn(['tanggapan', 'status']);
    });
}
};
