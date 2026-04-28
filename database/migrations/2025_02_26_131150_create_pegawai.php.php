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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->integer('id_pegawai')->autoIncrement();
            $table->bigInteger('nip')->unique();
            $table->string('nama', 255);
            $table->string('alamat', 255);
            $table->bigInteger('telp');
            $table->string('jenis_kelamin', 255);
            $table->string('jabatan', 255);
            $table->date('tgl_lahir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
