<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('interns', function (Blueprint $table) {
        $table->unsignedBigInteger('service_id')->nullable()->after('id');
        $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
    });
}


    /**
     * Reverse the migrations.
     */
  public function down(): void
{
    Schema::table('interns', function (Blueprint $table) {
        $table->dropForeign(['service_id']); // Supprime la contrainte FK
        $table->dropColumn('service_id');   // Supprime la colonne
    });
}

};
