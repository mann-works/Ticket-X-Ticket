<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventAndTicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizer = User::whereHas('roles', fn ($query) => $query->where('name', 'organizer'))->first()
            ?? User::first();

        if (! $organizer) {
            $organizer = User::create([
                'name' => 'Demo Organizer',
                'email' => 'organizer@example.com',
                'password' => bcrypt('password'),
                'current_role_id' => 2,
            ]);
        }

        $categoryNames = [
            'Music Festival',
            'Technology',
            'Sports',
            'Arts & Culture',
            'Games & Esports',
            'Food & Lifestyle',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function (string $name) {
            $slug = Str::slug($name);

            $category = Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'image' => $slug . '.png',
                ]
            );

            return [$slug => $category];
        });

        Storage::disk('public')->makeDirectory('events');

        $events = [
            ['Summer Beat Festival', 'music-festival', 'Jakarta Convention Center', 'Jakarta', '#2563eb', '#7c3aed', 'A two-day outdoor music festival featuring local and international performers.'],
            ['Laravel Developer Conference', 'technology', 'Indonesia Convention Exhibition', 'BSD City', '#0f766e', '#22c55e', 'A practical conference for developers covering Laravel, APIs, performance, and modern web tools.'],
            ['Jakarta City Marathon', 'sports', 'Gelora Bung Karno', 'Jakarta', '#dc2626', '#f97316', 'A community marathon for runners of every experience level, with 5K, 10K, and half-marathon routes.'],
            ['Modern Art Exhibition', 'arts-culture', 'National Gallery Indonesia', 'Jakarta', '#9333ea', '#ec4899', 'Discover modern paintings, sculptures, installations, and digital artwork from emerging artists.'],
            ['Indonesia Esports Cup', 'games-esports', 'Balai Kartini', 'Jakarta', '#1d4ed8', '#06b6d4', 'A competitive esports event with live matches, cosplay, creator booths, and community tournaments.'],
            ['Bandung Food Festival', 'food-lifestyle', 'Gedung Sate Plaza', 'Bandung', '#ea580c', '#eab308', 'Taste dishes from local chefs, culinary startups, and popular regional food vendors.'],
            ['Indie Rock Night', 'music-festival', 'The Pallas', 'Bandung', '#be123c', '#7c2d12', 'An energetic evening of indie rock, alternative bands, and live performances.'],
            ['Cloud & AI Summit', 'technology', 'Grand Hyatt', 'Jakarta', '#1e40af', '#7e22ce', 'Meet cloud architects and AI engineers through talks, demos, and technical workshops.'],
            ['Community Bicycle Tour', 'sports', 'Lapangan Gasibu', 'Bandung', '#047857', '#84cc16', 'A relaxed guided bicycle tour through Bandung with rest stops and community activities.'],
            ['Creative Culture Showcase', 'arts-culture', 'Cikapundung Creative Hub', 'Bandung', '#c026d3', '#4f46e5', 'A celebration of illustration, craft, photography, fashion, and local creative communities.'],
        ];

        foreach ($events as $index => $eventData) {
            [$name, $categorySlug, $address, $city, $colorOne, $colorTwo, $description] = $eventData;

            $imageName = 'events/fake-event-' . ($index + 1) . '.svg';
            $safeName = htmlspecialchars($name, ENT_XML1);

            $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675">
    <defs>
        <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="{$colorOne}"/>
            <stop offset="1" stop-color="{$colorTwo}"/>
        </linearGradient>
        <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
            <feDropShadow dx="0" dy="12" stdDeviation="16" flood-opacity="0.25"/>
        </filter>
    </defs>
    <rect width="1200" height="675" fill="url(#bg)"/>
    <circle cx="1050" cy="120" r="180" fill="#ffffff" opacity="0.08"/>
    <circle cx="120" cy="620" r="260" fill="#ffffff" opacity="0.06"/>
    <rect x="80" y="92" rx="28" width="1040" height="491" fill="#0f172a" opacity="0.78" filter="url(#shadow)"/>
    <rect x="130" y="150" rx="18" width="240" height="42" fill="#ffffff" opacity="0.16"/>
    <text x="152" y="178" fill="#ffffff" font-family="Arial, sans-serif" font-size="22" font-weight="700">TICKET X TICKET</text>
    <text x="130" y="340" fill="#ffffff" font-family="Arial, sans-serif" font-size="62" font-weight="800">{$safeName}</text>
    <text x="130" y="410" fill="#ffffff" opacity="0.82" font-family="Arial, sans-serif" font-size="28">{$city}  •  {$address}</text>
    <rect x="130" y="470" rx="12" width="210" height="58" fill="#ffffff"/>
    <text x="235" y="508" text-anchor="middle" fill="#0f172a" font-family="Arial, sans-serif" font-size="25" font-weight="800">GET TICKET</text>
</svg>
SVG;

            Storage::disk('public')->put($imageName, $svg);

            $category = $categories->get($categorySlug);

            $event = Event::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'address' => $address,
                    'city' => $city,
                    'image' => $imageName,
                    'description' => $description,
                    'terms_conditions' => 'Please arrive 30 minutes before the event starts. Tickets cannot be refunded after purchase. Follow the organizer and venue rules.',
                    'start_date' => now()->addDays(10 + ($index * 3))->toDateString(),
                    'end_date' => now()->addDays(11 + ($index * 3))->toDateString(),
                    'start_time' => $index % 2 === 0 ? '09:00:00' : '13:00:00',
                    'end_time' => $index % 2 === 0 ? '17:00:00' : '21:00:00',
                    'category_id' => $category->id,
                    'user_id' => $organizer->id,
                ]
            );

            $event->tickets()->delete();

            Ticket::create([
                'name' => 'General Admission',
                'description' => 'Standard event access and entry.',
                'price' => 75000 + ($index * 25000),
                'quantity' => 200,
                'event_id' => $event->id,
            ]);

            Ticket::create([
                'name' => 'VIP Admission',
                'description' => 'Priority entry, premium seating, and exclusive event access.',
                'price' => 150000 + ($index * 50000),
                'quantity' => 50,
                'event_id' => $event->id,
            ]);
        }

        $this->command->info('Seeded 10 fake events with local images and 20 tickets.');
    }
}
