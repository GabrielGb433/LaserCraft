<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            
            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description');
            $table->longText('description');
            
            // Pricing & Material
            $table->decimal('price', 10, 2);
            $table->string('material');
            
            // Dimensions
            $table->decimal('height', 8, 2)->nullable(); // cm
            $table->decimal('width', 8, 2)->nullable();  // cm
            $table->decimal('thickness', 8, 2)->nullable(); // mm
            
            // Production
            $table->integer('production_days')->default(1); // prazo em dias
            
            // Status & Visibility
            $table->boolean('is_featured')->default(false); // destaque
            $table->boolean('is_best_seller')->default(false); // mais vendido
            $table->boolean('active')->default(true);
            
            // SEO
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_keywords')->nullable();
            
            // Metadata
            $table->integer('view_count')->default(0);
            $table->timestamps();
            
            // Indexes
            $table->index('category_id');
            $table->index('slug');
            $table->index('active');
            $table->index('is_featured');
            $table->index('is_best_seller');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
