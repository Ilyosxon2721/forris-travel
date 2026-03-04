<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\Hotel;
use App\Models\Tour;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature   = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml for public pages';

    public function handle(): int
    {
        $sitemap = Sitemap::create();

        // Static pages
        foreach ([
            ['/', 1.0, 'daily'],
            ['/tours', 0.9, 'daily'],
            ['/hotels', 0.8, 'weekly'],
            ['/flights', 0.8, 'daily'],
            ['/blog', 0.7, 'weekly'],
            ['/about', 0.5, 'monthly'],
            ['/contacts', 0.5, 'monthly'],
            ['/visa', 0.6, 'monthly'],
        ] as [$path, $priority, $frequency]) {
            $sitemap->add(
                Url::create(config('app.url') . $path)
                    ->setPriority($priority)
                    ->setChangeFrequency($frequency)
            );
        }

        // Tours
        Tour::where('is_active', true)->cursor()->each(function (Tour $tour) use ($sitemap) {
            $sitemap->add(
                Url::create(route('tours.show', $tour->slug))
                    ->setPriority(0.85)
                    ->setChangeFrequency('weekly')
                    ->setLastModificationDate($tour->updated_at)
            );
        });

        // Hotels
        Hotel::where('is_active', true)->cursor()->each(function (Hotel $hotel) use ($sitemap) {
            $sitemap->add(
                Url::create(route('hotels.show', $hotel->slug))
                    ->setPriority(0.75)
                    ->setChangeFrequency('weekly')
                    ->setLastModificationDate($hotel->updated_at)
            );
        });

        // Blog
        BlogPost::where('status', 'published')->cursor()->each(function (BlogPost $post) use ($sitemap) {
            $sitemap->add(
                Url::create(route('blog.show', $post->slug))
                    ->setPriority(0.6)
                    ->setChangeFrequency('monthly')
                    ->setLastModificationDate($post->updated_at)
            );
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated: ' . public_path('sitemap.xml'));

        return self::SUCCESS;
    }
}
