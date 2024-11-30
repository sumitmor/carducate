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
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            //Custom Attributes
            $table->string('group_name', 50);
            $table->string('password', 50);
        });

        Schema::create('group_userinfo', function (Blueprint $table) {
            $table->BigInteger('group_id')->unsigned()->index();
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->BigInteger('user_id')->unsigned()->index();
            $table->foreign('user_id')->references('user_id')->on('userinfos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_userinfo');
        Schema::dropIfExists('groups');
    }
};
