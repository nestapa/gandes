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
        Schema::create('company_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('header_title')->nullable();
            $table->text('header_content')->nullable();
            $table->string('header_image')->nullable();
            $table->string('video_url')->nullable();
            
            $table->string('vision_title')->nullable();
            $table->text('vision_content')->nullable();
            $table->string('vision_image')->nullable();
            
            $table->string('count_project')->nullable()->default('0');
            $table->string('count_team')->nullable()->default('0');
            $table->string('count_review')->nullable()->default('0');
            
            $table->text('address')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('open_hours')->nullable();
            $table->longText('map_embed_code')->nullable();
            $table->text('footer_description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
