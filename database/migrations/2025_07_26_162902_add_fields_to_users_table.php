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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('umur')->nullable();
            $table->string('gender')->nullable();
            $table->string('activity')->nullable();
            $table->float('bb')->nullable(); // berat badan
            $table->float('tb')->nullable(); // tinggi badan
            $table->text('goal')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['umur', 'gender', 'activity', 'bb', 'tb', 'goal']);
        });
    }
};
