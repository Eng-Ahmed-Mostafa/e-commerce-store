<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneOrphanImages extends Command
{
    protected $signature = 'images:prune-orphans {--delete : Delete the orphaned files instead of only listing them}';

    protected $description = 'List image files on the public disk that no product, category or brand row points at';

    public function handle(): int
    {
        $referenced = [];

        foreach (Product::query()->get(['image', 'images']) as $product) {
            $referenced[] = $product->image;

            foreach ((array) ($product->images ?? []) as $image) {
                $referenced[] = $image;
            }
        }

        foreach (Category::query()->get(['images']) as $category) {
            foreach ((array) ($category->images ?? []) as $image) {
                $referenced[] = $image;
            }
        }

        foreach (Brand::query()->get(['image']) as $brand) {
            $referenced[] = $brand->image;
        }

        $referenced = array_flip(array_filter(array_map(
            fn ($path) => is_string($path) ? ltrim(trim($path), '/') : null,
            $referenced
        )));

        $disk = Storage::disk('public');
        $orphans = [];

        foreach (['products', 'categories', 'brands'] as $folder) {
            foreach ($disk->files($folder) as $file) {
                if (!isset($referenced[$file])) {
                    $orphans[] = $file;
                }
            }
        }

        if ($orphans === []) {
            $this->info('No orphaned image files found.');

            return self::SUCCESS;
        }

        $this->line(count($orphans) . ' orphaned image file(s):');

        foreach ($orphans as $orphan) {
            $this->line('  ' . $orphan);
        }

        if ($this->option('delete')) {
            $disk->delete($orphans);
            $this->info('Deleted ' . count($orphans) . ' orphaned file(s).');
        } else {
            $this->comment('Nothing deleted. Re-run with --delete to remove them.');
        }

        return self::SUCCESS;
    }
}
