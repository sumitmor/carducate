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
            $table->BigInteger('creator_id')->unsigned();
            $table->foreign('creator_id')->references('id')->on('userinfos')->onDelete('cascade');
        });

        Schema::create('course_grouping', function (Blueprint $table) {
            $table->BigInteger('course_id')->unsigned()->index();
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->BigInteger('grouping_id')->unsigned()->index();
            $table->foreign('grouping_id')->references('id')->on('groupings')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('course_userinfo', function (Blueprint $table) {
            $table->BigInteger('course_id')->unsigned()->index();
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->BigInteger('userinfo_id')->unsigned()->index();
            $table->foreign('userinfo_id')->references('id')->on('userinfos')->onDelete('cascade');
            $table->timestamps();
            $table->float('progress')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_grouping');
        Schema::dropIfExists('course_userinfo');
        Schema::dropIfExists('courses');
    }
};
