<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Ticket;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Category::updateOrCreate(
            ['slug' => 'games-and-esport'],
            ['name' => 'games and esport', 'image' => 'games.png']
        );

        Category::updateOrCreate(
            ['slug' => 'music-festival'],
            ['name' => 'music festival', 'image' => 'musicfes.png']
        );

        // $event = Event::create([
        //     'name' => 'Sample Event',
        //     'slug' => Str::slug('Sample Event'),
        //     'address' => '123 Main St',
        //     'city' => 'Sample City',
        //     'image' => 'sample_image.jpg',
        //     'description' => 'This is a sample event description.',
        //     'terms_conditions' => 'Sample terms and conditions.',
        //     'start_date' => now()->addDays(5),
        //     'end_date' => now()->addDays(10),
        //     'start_time' => '10:00:00',
        //     'end_time' => '18:00:00',
        //     'category_id' => '1',
        //     'user_id' => '1',
        // ]);


        // $ticket = Ticket::create([
        //     'name' => 'General Admission',
        //     'price' => 50.00,
        //     'quantity' => 100,
        //     'status' => 'active',
        //     'event_id' => $event->id, // Update this with a valid event ID
        // ]);
        $this->call([
            RoleAndPermissionSeeder::class,
            EventAndTicketSeeder::class,
        ]);
        // DB::table('ticket_user')->insert([
        //     [
        //         'ticket_code' => 'TICKETCODE123',
        //         'user_id' => 1,
        //         'ticket_id' => $ticket->id,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        //     [
        //         'ticket_code' => 'TICKETCODE456',
        //         'user_id' => 1,
        //         'ticket_id' => $ticket->id,
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ],
        // ]);
    }
}
