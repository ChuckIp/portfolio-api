<?php

namespace Database\Seeders;

// Laravel
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Define pages and their sections and their contents
        $pagesData = [
            'home page' => [
                'about me' => [
                    'section_title' => 'about me',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'about me',
                        'content_text' => 'Text about me here'
                    ]
                ],
                'contact information' => [
                    'section_title' => 'contact information',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'contact information',
                        'content_text' => 'Contact Information Text here'
                    ]
                ],
                'skills' => [
                    'section_title' => 'skills',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'skills',
                        'content_text' => 'List of skills here'
                    ]
                ],
                'experience' => [
                    'section_title' => 'experience',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'experience',
                        'content_text' => 'List of experience here'
                    ]
                ],
                'projects' => [
                    'section_title' => 'projects',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'projects',
                        'content_text' => 'List of projects here'
                    ]
                ],
                'education' => [
                    'section_title' => 'education',
                    'section_order' => 1,
                    'section_contents' => [
                        'content_title' => 'education',
                        'content_text' => 'List of education here'
                    ]
                ],
            ],
        ];

        foreach ($pagesData as $page => $pageSections) {
            // Insert page
            $pageId = DB::table('pages')->insertGetId([
                'page_title' => $page,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Insert page section and contents
            foreach ($pageSections as $sectionContents) {
                // Insert Section
                $sectionId = DB::table('page_sections')->insertGetId([
                    'page_id' => $pageId,
                    'section_title' => $sectionContents['section_title'],
                    'section_order' => $sectionContents['section_order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                // Insert section contents
                DB::table('section_contents')->insert([
                    'section_id' => $sectionId,
                    'content_title' => $sectionContents['section_contents']['content_title'],
                    'content_text' => $sectionContents['section_contents']['content_text'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
