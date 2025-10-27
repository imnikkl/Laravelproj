<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFreeAdsRemainingToUsersTable extends Migration
{
    /**
     * Rulează migrarea.
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('free_ads_remaining')->default(3)->after('slug');
        });
    }

    /**
     * Revert migrarea.
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('free_ads_remaining');
        });
    }
}
