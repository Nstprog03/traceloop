<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CollectionExceptions;

class CollectionExceptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exceptions = file_get_contents(storage_path('collections/collection_exceptions.json'));
        $exceptions = json_decode($exceptions, true)['collection_exceptions'];
        CollectionExceptions::insert($exceptions);
    }
}
