<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTrabalhoAprovacaoEmailsTable extends Migration
{
    public function up()
    {
        Schema::create('trabalho_aprovacao_emails', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('trabalho_id')->unsigned();
            $table->integer('pessoa_id')->unsigned();
            $table->string('email')->nullable();
            $table->string('status', 20);
            $table->text('erro')->nullable();
            $table->integer('tentativas')->default(0);
            $table->dateTime('enviado_em')->nullable();
            $table->timestamps();

            $table->unique(array('trabalho_id', 'pessoa_id'));
        });
    }

    public function down()
    {
        Schema::dropIfExists('trabalho_aprovacao_emails');
    }
}
