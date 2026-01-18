<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKendaraanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->references('id')->on('kategori')->onDelete('cascade');
            $table->string('no_polisi', 50);
            $table->enum('jenis', ['manual','otomatis']);
            $table->string('merek', 50);
            $table->string('bahan_bakar', 50);
            $table->integer('kapasitas');
            $table->integer('harga_sewa');
            $table->json('foto');
            $table->text('deskripsi');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kendaraan');
    }
}
