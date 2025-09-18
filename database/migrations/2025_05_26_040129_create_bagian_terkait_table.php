<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bagian_terkait', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bagian');
            $table->string('pic'); // Person in Charge
            $table->string('jam_operasional');
            $table->string('no_telp');
            $table->string('email');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->text('lokasi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('bagian_terkait');
    }
};