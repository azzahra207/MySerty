<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrganizationsTable extends Migration
{
    public function up()
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->integer('id', true);
            $table->text('Nama');
            $table->text('Logo');
            $table->text('Kode');
        });
    }

    public function down()
    {
        Schema::dropIfExists('organizations');
    }
}
