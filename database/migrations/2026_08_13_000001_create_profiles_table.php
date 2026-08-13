<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->default('Tahleel Nazar Tagelsir Abbas');
            $table->string('badge_title')->default('FULL STACK DEVELOPER');
            $table->string('hero_title')->default('TAHLEEL NAZAR');
            $table->string('hero_subtitle')->default('SOFTWARE ENGINEER');
            $table->text('hero_bio')->nullable();
            $table->string('about_heading')->default('Academic & Professional Background');
            $table->text('about_text')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('hero_bg_image')->nullable();
            $table->string('cv_file')->nullable();
            $table->string('email')->default('tahleelnazar168@gmail.com');
            $table->string('phone')->nullable()->default('0110923027');
            $table->string('location')->nullable()->default('Mamora, Khartoum, Sudan');
            $table->string('facebook_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
