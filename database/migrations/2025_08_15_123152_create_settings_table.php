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
        Schema::create('settings', function (Blueprint $table) {
        $table->id();
        // قسم من نحن
        $table->text('about_us')->nullable();
        $table->string('about_us_image')->nullable();
        $table->string('join_team_link')->nullable();

        // روابط تحميل التطبيق
        $table->string('app_android_link')->nullable();
        $table->string('app_android_image')->nullable();
        $table->string('app_ios_link')->nullable();
        $table->string('app_ios_image')->nullable();

        // معلومات التواصل
        $table->string('email')->nullable();
        $table->string('phone')->nullable();

        // وسائل التواصل الاجتماعي
        $table->string('facebook')->nullable();
        $table->string('twitter')->nullable();
        $table->string('instagram')->nullable();
        $table->string('youtube')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
