<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Rulează migrarea.
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('amount'); // Suma plătită în cenți (ex. 1000 = 10.00 RON)
            $table->string('currency')->default('usd'); // Moneda tranzacției
            $table->string('status')->default('pending'); // Statusul plății (pending, succeeded, failed)
            $table->string('stripe_payment_id')->nullable(); // ID Stripe al plății
            $table->timestamps();

            // Relația cu tabela users
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Revert migrarea.
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
