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
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            //custom added attributes
            $table->string('name', 50);
        });

        Schema::create('role_userinfo', function (Blueprint $table){
           $table->BigInteger('role_id')->unsigned()->index();
           $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
           $table->BigInteger('userinfo_id')->unsigned()->index();
           $table->foreign('userinfo_id')->references('id')->on('userinfos')->onDelete('cascade');
           $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_userinfo');
        Schema::dropIfExists('roles');
    }
};
