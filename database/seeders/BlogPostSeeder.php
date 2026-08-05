<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Why Now Is the Best Time to Buy Land in Tanzania',
                'slug' => 'why-now-is-the-best-time-to-buy-land-in-tanzania',
                'category' => 'Buying Guide',
                'excerpt' => 'From Dar es Salaam to Zanzibar, land prices are rising fast. Here is what smart buyers need to know before signing any agreement.',
                'body' => "Tanzania's real estate market continues to grow rapidly, driven by urbanisation, infrastructure projects and a young population. In this guide we walk through due diligence, title verification and payment planning.\n\nAlways confirm that a plot has a clean title (Hati ya Ardhi or CCM number), verify the survey plan, and deal only with registered property firms. With flexible payment plans, buying land has never been more accessible.",
                'image_path' => 'images/blog/buying-land.jpg',
                'video_url' => 'https://cdn.pixabay.com/video/2021/01/05/61193-497862950_large.mp4',
                'author_name' => 'REMS Marketing',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Inside Look: Our New Residential Development in Kibada',
                'slug' => 'inside-look-kibada-residential-development',
                'category' => 'Project Spotlight',
                'excerpt' => 'A video tour of our flagship project — prime residential plots with modern infrastructure, clean water and access roads.',
                'body' => "Take a video walk-through of our Kibada development. Located in a fast-growing part of Dar es Salaam, this project features surveyed plots, all-weather access roads and reliable utilities.\n\nUnits are limited and interest has been high. Book a site visit with our team to see the plots in person.",
                'image_path' => 'images/blog/kibada.jpg',
                'video_url' => 'https://cdn.pixabay.com/video/2022/05/04/115980-706323936_large.mp4',
                'author_name' => 'REMS Marketing',
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'How to Finance Your First Property in Tanzania',
                'slug' => 'how-to-finance-your-first-property',
                'category' => 'Finance',
                'excerpt' => 'Flexible payment plans, instalments and smart budgeting — learn how to own your first plot or home without the stress.',
                'body' => "Owning property is a milestone, but financing it can feel overwhelming. REMS offers flexible instalment plans tailored to your budget. Start with a small reservation fee, then spread the balance over a period that works for you.\n\nRemember to factor in transfer fees, survey costs and legal documentation when budgeting.",
                'image_path' => 'images/blog/finance.jpg',
                'video_url' => null,
                'author_name' => 'REMS Marketing',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Top 5 Regions for Property Investment in 2026',
                'slug' => 'top-5-regions-for-property-investment-2026',
                'category' => 'Market Insights',
                'excerpt' => 'Dar es Salaam, Dodoma, Mwanza, Arusha and Zanzibar lead the pack. Here is why investors are watching these regions.',
                'body' => "Data from across the country shows strong demand in five key regions. Dar es Salaam remains the commercial hub, Dodoma grows with the capital city move, while Mwanza, Arusha and Zanzibar attract tourism and trade investment.\n\nEach region offers a different risk and return profile. Our team can help match you with the right opportunity.",
                'image_path' => 'images/blog/regions.jpg',
                'video_url' => null,
                'author_name' => 'REMS Research',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'What to Look For During a Property Site Visit',
                'slug' => 'what-to-look-for-during-property-site-visit',
                'category' => 'Buying Guide',
                'excerpt' => 'Check the plot size, accessibility, drainage and utilities. Our checklist makes every site visit count.',
                'body' => "A site visit is the most important step before buying. Verify the actual plot size against the survey, check neighbouring developments, confirm access to water and electricity, and inspect road conditions during the rainy season.\n\nBook a visit through our website and a member of our team will guide you through the whole process.",
                'image_path' => 'images/blog/site-visit.jpg',
                'video_url' => null,
                'author_name' => 'REMS Sales',
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'Building Your Dream Home: From Plot to Keys',
                'slug' => 'building-your-dream-home-from-plot-to-keys',
                'category' => 'Build & Design',
                'excerpt' => 'A step-by-step video guide covering planning permission, contractors, materials and project management.',
                'body' => "Building a home is a journey. Start with proper planning permission, hire licensed contractors, and source materials carefully. Track your budget closely and inspect progress at every stage.\n\nWatch the video for a full walk-through of the process from plot to keys.",
                'image_path' => 'images/blog/building-home.jpg',
                'video_url' => 'https://cdn.pixabay.com/video/2023/10/17/185341-875417497_large.mp4',
                'author_name' => 'REMS Construction',
                'published_at' => now()->subDays(22),
            ],
        ];

        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }
    }
}
