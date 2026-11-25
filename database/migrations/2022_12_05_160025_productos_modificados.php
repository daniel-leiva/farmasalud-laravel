<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('productos_modificados', function(Blueprint $table){
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->longText('descripcion');
            $table->string('marca');
            $table->decimal('precio');
            $table->longText('imagen');
            $table->bigInteger('presentacion_id')->unsigned();
            $table->foreign('presentacion_id')->references('id')->on('presentaciones')->onDelete('cascade');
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
        //
    }
};
