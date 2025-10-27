<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdPageTable extends Migration
{
    /**
     * Rulează migrațiile.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ad_page', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ad_id')->constrained('ads')->onDelete('cascade');
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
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
        Schema::dropIfExists('ad_page');
    }
}
