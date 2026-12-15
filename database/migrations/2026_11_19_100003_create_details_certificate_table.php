<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailsCertificateTable extends Migration
{
    public function up()
    {
        Schema::create('details_certificate', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_Sertifikat');
            $table->text('NamaPenerima');
            $table->text('Email')->nullable();
            $table->text('NomorSertifikat');
            $table->longText('Elemen')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('details_certificate');
    }
}
