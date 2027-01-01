<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('theme', 10)->default('kertas');
            $table->string('accent_color', 10)->default('hijau');
            $table->string('button_style', 10)->default('garis');
            $table->string('profile_layout', 10)->default('tengah');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['theme', 'accent_color', 'button_style', 'profile_layout']);
        });
    }
};
