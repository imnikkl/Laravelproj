<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    /**
     * Rulează migrațiile.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Numele paginii (ex: "Pagina Principală")
            $table->string('slug')->unique(); // Slug-ul paginii pentru identificare unică
            $table->timestamps();
        });
    }

    /**
     * Reversarea migrațiilor.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pages');
    }
}
