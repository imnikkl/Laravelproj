<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveContactMethodFromAdsTable extends Migration
{
    public function up()
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn('contact_method');
        });
    }

    public function down()
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->string('contact_method')->nullable();
        });
    }
}
