<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class ContentBlocksSeed extends AbstractSeed
{
    public function run(): void
    {
        $data = [


//            [
//                'parent' => 'global',
//                'label' => 'Footer Text',
//                'description' => 'Footer copyright line.',
//                'slug' => 'footer-text',
//                'type' => 'text',
//                'value' => '© ' . date('Y') . ' IconicPrints. All rights reserved.',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Admin Dashboard Title',
//                'description' => 'Shown at the top of the admin layout.',
//                'slug' => 'admin-dashboard-title',
//                'type' => 'text',
//                'value' => 'Admin Dashboard',
//            ],
//            [
//                'parent' => 'global',
//                'label' => 'Site Title',
//                'description' => 'Used in <title> and header.',
//                'slug' => 'site-title',
//                'type' => 'text',
//                'value' => 'IconicPrints',
//            ],
            [
                'parent' => 'home',
                'label' => 'Home Title',
                'description' => 'Shown in the hero section.',
                'slug' => 'home-title',
                'type' => 'text',
                'value' => 'IconicPrints.',
            ],
            [
                'parent' => 'home',
                'label' => 'Home About',
                'description' => 'About section HTML.',
                'slug' => 'home-about',
                'type' => 'html',
                'value' => '<h2>About IconicPrints.</h2>
                 <p>At <strong>IconicPrints</strong>, we pioneer excellence in printing by combining cutting-edge
                 technology with creative craftsmanship. From vibrant flags to bold billboards, we bring your brand to life through stunning visual impact and unmatched print quality.
                 Every project is handled with precision, ensuring that your message doesn’t just stand out — it stays memorable.</p>',
            ],
            [
                'parent' => 'global',
                'label' => 'Footer Name',
                'description' => 'Company name shown in the footer.',
                'slug' => 'footer-name',
                'type' => 'text',
                'value' => 'IconicPrints',
            ],
            [
                'parent' => 'global',
                'label' => 'Footer Address',
                'description' => 'Business address in the footer.',
                'slug' => 'footer-address',
                'type' => 'text',
                'value' => 'Melbourne, VIC',
            ],
            [
                'parent' => 'global',
                'label' => 'Footer Phone',
                'description' => 'Contact phone number.',
                'slug' => 'footer-phone',
                'type' => 'text',
                'value' => '(03) 9543 1234',
            ],
            [
                'parent' => 'global',
                'label' => 'Footer Email',
                'description' => 'Contact email address.',
                'slug' => 'footer-email',
                'type' => 'text',
                'value' => 'contact@iconicprints.com',
            ],

        ];

        //to prevent extra seedings
        $slugs = array_column($data, 'slug');
        $this->query(sprintf(
            "DELETE FROM content_blocks WHERE slug IN ('%s')",
            implode("','", array_map('addslashes', $slugs))
        ));

        $this->table('content_blocks')->insert($data)->save();
    }
}
