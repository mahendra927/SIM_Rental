<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupirTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supir', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 50);
            $table->char('no_ktp', 16);
            $table->char('no_sim', 16);
            $table->string('tempat_lahir', 100);
            $table->date('tgl_lahir');
            $table->boolean('jenis_kelamin');
            $table->char('telp', 20);
            $table->string('alamat', 100);
            $table->string('foto', 100);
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
        Schema::dropIfExists('supir');
    }
}
