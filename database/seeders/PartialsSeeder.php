<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PartialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Define partials and their contents
        $partialsData = [
            'navigation' => [
                'about me',
                'contact information',
                'skills',
                'experience',
                'projects',
                'education',
            ],
            'footer' => [
                'about me',
                'contact information',
                'skills',
                'experience',
                'projects',
                'education',
            ],
        ];

        foreach ($partialsData as $title => $contents) {
            // Insert partial
            $partialId = DB::table('partials')->insertGetId([
                'partial_title' => $title,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Insert associated contents
            foreach ($contents as $content) {
                DB::table('partial_contents')->insert([
                    'partial_id' => $partialId,
                    'content' => $content,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
