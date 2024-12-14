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
        Schema::create('groupings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            //Custom Attributes
            $table->string('grouping_name', 50);
            $table->string('password', 50);
            $table->BigInteger('creator_id')->unsigned();
            $table->foreign('creator_id')->references('id')->on('userinfos')->onDelete('cascade');
        });

        Schema::create('grouping_userinfo', function (Blueprint $table) {
            $table->BigInteger('grouping_id')->unsigned()->index();
            $table->foreign('grouping_id')->references('id')->on('groupings')->onDelete('cascade');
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
        Schema::dropIfExists('course_group');
        Schema::dropIfExists('grouping_userinfo');
        Schema::dropIfExists('groupings');
    }
};
