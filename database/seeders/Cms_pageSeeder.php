<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CmsPage;

class Cms_pageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cmsPageRecords = [
            [
                
                'title' => 'About Us',
                'description' => 'content is comming soon',
                'url' => 'about-us',
                'meta_title' => 'About Us',
                'meta_description' => 'about us content',
                'meta_keywords' => 'about us',
                'status' => 1,
               
            ],

            [
                
                'title' => 'terms & conditions',
                'description' => 'content is comming soon',
                'url' => 'terms-conditions',
                'meta_title' => 'terms & conditions',
                'meta_description' => 'terms & conditions content',
                'meta_keywords' => 'terms  conditions',
                'status' => 1,
               
            ],
            [
                
                'title' => 'privacy policy',
                'description' => 'content is comming soon',
                'url' => 'privacy-policy',
                'meta_title' => 'privacy policy',
                'meta_description' => 'privacy policy content',
                'meta_keywords' => 'privacy policy',
                'status' => 1,
               
            ],

            
        ];


        foreach ($cmsPageRecords as $cmsPageRecord) {
            CmsPage::create($cmsPageRecord);
        }



    }
}
