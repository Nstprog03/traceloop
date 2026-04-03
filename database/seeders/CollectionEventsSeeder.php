<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CollectionEvents;

class CollectionEventsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $events = file_get_contents(storage_path('collections/collection_events.json'));
        $events = json_decode($events, true)['collection_events'];
        CollectionEvents::insert($events);
    }
}
