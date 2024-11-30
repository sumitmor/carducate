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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            //Custom Attributes
            $table->string('course_name', 50);
            $table->boolean('visible');
        });

        Schema::create('course_group', function (Blueprint $table) {
            $table->BigInteger('course_id')->unsigned()->index();
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->BigInteger('group_id')->unsigned()->index();
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('course_userinfo', function (Blueprint $table) {
            $table->BigInteger('course_id')->unsigned()->index();
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->BigInteger('userinfo_id')->unsigned()->index();
            $table->foreign('userinfo_id')->references('user_id')->on('userinfos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_group');
        Schema::dropIfExists('course_userinfo');
        Schema::dropIfExists('courses');
    }
};
