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
        // Haupttabelle für Gruppierungen
        Schema::create('groupings', function (Blueprint $table) {
            $table->id();
            $table->string('grouping_name', 50);
            $table->string('password', 50);
            $table->foreignId('creator_id')->constrained('users')->onDelete('cascade'); // Verweis auf users-Tabelle
            $table->timestamps();
        });

        // Pivot-Tabelle für Benutzer und Gruppierungen
        Schema::create('grouping_userinfo', function (Blueprint $table) {
            $table->foreignId('grouping_id')->constrained('groupings')->onDelete('cascade');
            $table->foreignId('userinfo_id')->constrained('userinfos')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reihenfolge beim Löschen beachten (Pivot zuerst löschen)
        Schema::dropIfExists('grouping_userinfo');
        Schema::dropIfExists('groupings');
    }
};
