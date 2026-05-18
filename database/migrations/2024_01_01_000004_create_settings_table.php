<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            
            // Contact Info
            $table->string('whatsapp')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('phone')->nullable();
            
            // Content
            $table->longText('institutional_text')->nullable();
            
            // Hero Section
            $table->string('hero_title')->nullable();
            $table->string('hero_subtitle')->nullable();
            
            // SEO
            $table->string('site_title')->nullable();
            $table->text('site_description')->nullable();
            
            // Additional Settings
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('currency')->default('BRL');
            $table->string('timezone')->default('America/Sao_Paulo');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
