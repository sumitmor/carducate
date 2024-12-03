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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->timestamps();

            //Custom Attributes
            $table->text('question');
            $table->text('answer');
            $table->text('category')->nullable();
            $table->BigInteger('stack_id')->unsigned()->index()->nullable();
            $table->foreign('stack_id')->references('id')->on('stacks')->onDelete('cascade');
        });

        Schema::create('card_category', function (Blueprint $table) {
            $table->BigInteger('card_id')->unsigned()->index();
            $table->foreign('card_id')->references('id')->on('cards')->onDelete('cascade');
            $table->BigInteger('category_id')->unsigned()->index();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_category');
        Schema::dropIfExists('cards');
    }
};
