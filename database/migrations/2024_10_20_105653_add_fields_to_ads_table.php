<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToAdsTable extends Migration
{
    public function up()
    {
        Schema::table('ads', function (Blueprint $table) {
            // Verifică dacă coloana 'description' nu este deja de tip 'text'
            if (Schema::hasColumn('ads', 'description')) {
                // Modifică tipul coloanei 'description' doar dacă este necesar
                $table->text('description')->change();
            }

            // **Elimină sau comentează linia care adaugă 'main_image'**
            // $table->string('main_image')->after('price');

            // Adaugă doar coloanele care nu există deja
            if (!Schema::hasColumn('ads', 'additional_images')) {
                $table->text('additional_images')->nullable()->after('main_image');
            }

            if (!Schema::hasColumn('ads', 'category_id')) {
                $table->unsignedBigInteger('category_id')->nullable()->after('additional_images');
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            }

            if (!Schema::hasColumn('ads', 'is_favorite')) {
                $table->boolean('is_favorite')->default(false)->after('category_id');
            }

            if (!Schema::hasColumn('ads', 'phone_number')) {
                $table->string('phone_number')->nullable()->after('is_favorite');
            }

            if (!Schema::hasColumn('ads', 'telegram_username')) {
                $table->string('telegram_username')->nullable()->after('phone_number');
            }

            if (!Schema::hasColumn('ads', 'viber_number')) {
                $table->string('viber_number')->nullable()->after('telegram_username');
            }

            if (!Schema::hasColumn('ads', 'whatsapp_number')) {
                $table->string('whatsapp_number')->nullable()->after('viber_number');
            }
        });
    }

    public function down()
    {
        Schema::table('ads', function (Blueprint $table) {
            // Elimină cheile externe dacă există
            if (Schema::hasColumn('ads', 'category_id')) {
                $table->dropForeign(['category_id']);
            }

            // **Elimină sau comentează linia care șterge 'main_image'**
            // $table->dropColumn('main_image');

            // Elimină doar coloanele care există
            if (Schema::hasColumn('ads', 'additional_images')) {
                $table->dropColumn('additional_images');
            }
            if (Schema::hasColumn('ads', 'category_id')) {
                $table->dropColumn('category_id');
            }
            if (Schema::hasColumn('ads', 'is_favorite')) {
                $table->dropColumn('is_favorite');
            }
            if (Schema::hasColumn('ads', 'phone_number')) {
                $table->dropColumn('phone_number');
            }
            if (Schema::hasColumn('ads', 'telegram_username')) {
                $table->dropColumn('telegram_username');
            }
            if (Schema::hasColumn('ads', 'viber_number')) {
                $table->dropColumn('viber_number');
            }
            if (Schema::hasColumn('ads', 'whatsapp_number')) {
                $table->dropColumn('whatsapp_number');
            }

            // Revino la tipul original al coloanei 'description' dacă este necesar
            $table->string('description', 255)->change();
        });
    }
}
