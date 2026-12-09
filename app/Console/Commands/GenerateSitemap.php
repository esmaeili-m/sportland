<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\SitemapGenerator;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate the website sitemap';

    public function handle(): int
    {
        $this->info('Generating sitemap...');

        $url = config('app.url');

        SitemapGenerator::create($url)
            ->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap generated successfully!');
        $this->info('File: ' . public_path('sitemap.xml'));

        return self::SUCCESS;
    }
}
