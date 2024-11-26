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

        Schema::create('user_role', function (Blueprint $table){
           $table->BigInteger('role_id')->unsigned()->index();
           $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
           $table->BigInteger('user_id')->unsigned()->index();
           $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
           $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_role');
        Schema::dropIfExists('roles');
    }
};
