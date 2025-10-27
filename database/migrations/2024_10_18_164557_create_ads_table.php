<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id(); // ID unic pentru fiecare anunț
            $table->string('title'); // Titlul anunțului
            $table->string('description'); // Descrierea anunțului
            $table->decimal('price', 8, 2); // Prețul produsului/anunțului
            $table->string('contact_method'); // Metoda de contact (WhatsApp, Viber, etc.)
            $table->string('image')->nullable(); // Calea către imaginea produsului (opțional)
            $table->timestamps(); // Timestamps pentru creat și actualizat
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ads');
    }
}
