<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMemberTable extends Migration
{
    public function up()
    {
        Schema::create('member', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('id_Organisasi');
            $table->integer('id_User');
            $table->text('role');
        });
    }

    public function down()
    {
        Schema::dropIfExists('member');
    }
}
