<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Support\TextNormalizer;
use Illuminate\Console\Command;

class BackfillAscii extends Command
{
    protected $signature = 'app:backfill-ascii';
    protected $description = 'Populate *_ascii for existing products, brands, and categories';

    public function handle(): int
    {
        $this->info('Processing products...');
        Product::query()->each(function (Product $p) {
            $p->name_ascii = TextNormalizer::ascii($p->name ?? '');
            $p->short_desc_ascii = TextNormalizer::ascii($p->short_desc ?? '');
            $p->saveQuietly();
        });

        $this->info('Processing brands...');
        Brand::query()->each(function (Brand $b) {
            $b->name_ascii = TextNormalizer::ascii($b->name ?? '');
            $b->saveQuietly();
        });

        $this->info('Processing categories...');
        Category::query()->each(function (Category $c) {
            $c->name_ascii = TextNormalizer::ascii($c->name ?? '');
            $c->saveQuietly();
        });

        $this->info('Backfill complete.');
        return self::SUCCESS;
    }
}

