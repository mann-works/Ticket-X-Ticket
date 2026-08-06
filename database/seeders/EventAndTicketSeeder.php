<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Ticket;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class EventAndTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $event = Event::create([
            'name' => 'Sample Event',
            'slug' => Str::slug('Sample Event'),
            'address' => '123 Main St',
            'city' => 'Sample City',
            'image' => 'sample_image.jpg',
            'description' => 'This is a sample event description.',
            'terms_conditions' => 'Sample terms and conditions.',
            'start_date' => now()->addDays(5),
            'end_date' => now()->addDays(10),
            'start_time' => '10:00:00',
            'end_time' => '18:00:00',
            'category_id' => '1',
            'user_id' => '1',
        ]);
    }
}
