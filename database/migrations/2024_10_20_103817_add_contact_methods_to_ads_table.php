<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContactMethodsToAdsTable extends Migration
{
    public function up()
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('contact_method');
            $table->string('telegram_username')->nullable()->after('phone_number');
            $table->string('viber_number')->nullable()->after('telegram_username');
            $table->string('whatsapp_number')->nullable()->after('viber_number');
        });
    }

    public function down()
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn(['phone_number', 'telegram_username', 'viber_number', 'whatsapp_number']);
        });
    }
}
