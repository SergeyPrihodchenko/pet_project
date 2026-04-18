<?php
// database/seeders/ChannelSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Channel;

class ChannelSeeder extends Seeder
{
    public function run()
    {
        $channels = [
            'PPC',
            'Social Media Ads (VK / OK)',
            'Сlassifieds',
            'SMM',
            'SEO',
            'YouTube & Video Hostings',
            'Messenger Traffic',
            'Influencer Marketing / Bloggers',
            'Marketplaces (Ozon, WB)',
            'E-commerce Platforms',
            'Remarketing',
            'Push Notifications',
            'In-App',
            'Leadgen'
        ];
        
        foreach ($channels as $channel) {
            Channel::create(['name' => $channel]);
        }
    }
}