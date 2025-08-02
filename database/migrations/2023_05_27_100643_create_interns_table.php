<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInternsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
     Schema::create('interns', function (Blueprint $table) {
    $table->id();
    $table->string('firstName');
    $table->string('lastName');
    $table->integer('age');
    $table->string('cin');
    $table->string('phone');
    $table->string('address');
    $table->string('school');

    
    $table->unsignedBigInteger('service_id');
    $table->date('startDate');
    $table->date('endDate');
    $table->string('image')->nullable();
    $table->timestamps();

    // Optionnel : ajoute une contrainte FK si tu veux
    $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('interns');
    }
}
