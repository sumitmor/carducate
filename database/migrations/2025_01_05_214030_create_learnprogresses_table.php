<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('learnprogresses', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('userinfo_id')->unsigned()->index();
            $table->foreign('userinfo_id')->references('id')->on('userinfos')->onDelete('cascade');
            $table->BigInteger('card_id')->unsigned()->index();
            $table->foreign('card_id')->references('id')->on('cards')->onDelete('cascade');
            $table->integer('repetitions')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learnprogresses');
    }
};
