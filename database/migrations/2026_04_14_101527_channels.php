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
        Schema::create('channels', function (Blueprint $table) {
            $table->id();
            $table->enum('name', ['PPC', 'Social Media Ads (VK / OK)', 'Сlassifieds', 'SMM', 'SEO', 'YouTube & Video Hostings', 'Messenger Traffic', 'Influencer Marketing / Bloggers', 'Marketplaces (Ozon, WB)', 'E-commerce Platforms', 'Remarketing', 'Push Notifications', 'In-App', 'Leadgen']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('channels');
    }
};
