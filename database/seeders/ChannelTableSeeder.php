<?php

namespace Database\Seeders;

use App\Models\SalesChannel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChannelTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        SalesChannel::firstOrCreate([
            'slug' => 'gogroopie',
        ], [
            'name' => 'Gogroopie',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'groupon',
        ], [
            'name' => 'Groupon',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'wowcher',
        ], [
            'name' => 'Wowcher',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'xstreamgym',
        ], [
            'name' => 'Xstreamgym',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'amazon',
        ], [
            'name' => 'Amazon',
        ]);
        SalesChannel::firstOrCreate([
            'slug' => 'ejogga',
        ], [
            'name' => 'Ejogga',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'tracking',
        ], [
            'name' => 'Tracking',
        ]);
        SalesChannel::firstOrCreate([
            'slug' => 'boomtekk',
        ], [
            'name' => 'Boomtekk',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'delivery@bingbangbosh.com',
        ], [
            'name' => 'Bingbangbosh',
        ]);

        SalesChannel::firstOrCreate([
            'slug' => 'delivery@bingbangbosh.com',
        ], [
            'name' => 'Bingbangbosh',
        ]);
    }
}
