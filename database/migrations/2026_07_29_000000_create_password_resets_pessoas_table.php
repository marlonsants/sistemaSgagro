<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreatePasswordResetsPessoasTable extends Migration
{
    public function up()
    {
        Schema::create('password_resets_pessoas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email', 100);
            $table->string('token', 64);
            $table->timestamp('created_at');
            $table->timestamp('used_at')->nullable();
            $table->index('email');
            $table->index('token');
        });
    }

    public function down()
    {
        Schema::dropIfExists('password_resets_pessoas');
    }
}
