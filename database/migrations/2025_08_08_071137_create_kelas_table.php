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
         Schema::create('kelas', function (Blueprint $table) {
    $table->id();
    $table->string('nama_kelas', 100);
    $table->string('deskripsi', 255)->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['kelas_id']); // nama kolom fk di tabel users
    });

    Schema::dropIfExists('kelas');
    }
};
