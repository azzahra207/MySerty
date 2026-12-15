<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCertificatesTable extends Migration
{
    public function up()
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_Organisasi');
            $table->text('Judul');
            $table->text('Background')->nullable();
            $table->text('Orientasi');
            $table->text('Ukuran');
            $table->text('Elemen')->nullable();
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent();
            $table->boolean('is_Premium')->default(false);
        });
    }

    public function down()
    {
        Schema::dropIfExists('certificates');
    }
}
