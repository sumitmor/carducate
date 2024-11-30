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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            
            //custom added attributes
            $table->biginteger('sender_id')->unsigned()->index();
            $table->foreign('sender_id')->references('user_id')->on('userinfos')->onDelete('cascade');
            $table->biginteger('receiver_id')->unsigned()->index();
            $table->foreign('receiver_id')->references('user_id')->on('userinfos')->onDelete('cascade');
            $table->text('msg');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
