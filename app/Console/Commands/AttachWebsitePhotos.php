<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use App\Models\Project;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AttachWebsitePhotos extends Command
{
    protected $signature = 'rems:photos {--force : Re-download and overwrite}';

    protected $description = 'Populate missing photos for website, blog and projects (live-testing demo assets)';

    private array $landPhotos = [
        'photo-1526772662000-3f88f10405ff',
        'photo-1493246507139-91e8fad9978e',
        'photo-1500382017468-9049fed747ef',
        'photo-1500530855697-b586d89ba3ee',
        'photo-1477959858617-67f85cf4f1df',
        'photo-1472214103451-9374bd1c798e',
        'photo-1500076656116-558758c991c1',
        'photo-1469474968028-56623f02e42e',
        'photo-1506744038136-46273834b3fb',
        'photo-1470071459604-3b5ec3a7fe05',
        'photo-1502082553048-f009c37129b9',
        'photo-1441974231531-c6227db76b6e',
    ];

    private array $blogPhotos = [
        'buying-land' => 'photo-1500382017468-9049fed747ef',
        'kibada' => 'photo-1500530855697-b586d89ba3ee',
        'finance' => 'photo-1554224155-6726b3ff858f',
        'regions' => 'photo-1587474260584-136574528ed5',
        'site-visit' => 'photo-1541888946425-d81bb19240f5',
        'building-home' => 'photo-1580587771525-78b9dba3b914',
    ];

    public function handle(): int
    {
        $force = $this->option('force');

        $this->attachPropertyPhotos($force);
        $this->attachProjectPhotos($force);
        $this->attachBlogPhotos($force);

        $this->info('Done. All photos populated.');
        return self::SUCCESS;
    }

    private function attachPropertyPhotos(bool $force): void
    {
        $disk = Storage::disk('public');
        $poolPath = 'properties/pool';
        if (!is_dir($disk->path($poolPath))) {
            mkdir($disk->path($poolPath), 0775, true);
        }
        $localPool = [];
        foreach ($this->landPhotos as $i => $id) {
            $file = "{$poolPath}/land_{$i}.jpg";
            if ($force || !$disk->exists($file)) {
                $this->download($id, $disk->path($file));
                $this->info("  downloaded $file");
            }
            $localPool[] = $file;
        }

        $properties = Property::doesntHave('images')->get();
        $added = 0;
        foreach ($properties as $i => $property) {
            $primary = $localPool[$i % count($localPool)];
            $gallery = $localPool[($i + 4) % count($localPool)];
            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $primary,
                'is_primary' => true,
                'caption' => $property->name,
                'sort_order' => 0,
            ]);
            PropertyImage::create([
                'property_id' => $property->id,
                'path' => $gallery,
                'is_primary' => false,
                'caption' => "{$property->name} — site view",
                'sort_order' => 1,
            ]);
            $added++;
        }
        $this->info("Properties: added images to $added listings (pool: " . count($localPool) . ').');
    }

    private function attachProjectPhotos(bool $force): void
    {
        $disk = Storage::disk('public');
        $projects = Project::whereNull('map_image_path')->get();
        $added = 0;
        foreach ($projects as $i => $project) {
            $file = "projects/project_{$project->id}.jpg";
            if ($force || !$disk->exists($file)) {
                $dir = $disk->path('projects');
                if (!is_dir($dir)) {
                    mkdir($dir, 0775, true);
                }
                $id = $this->landPhotos[$i % count($this->landPhotos)];
                $this->download($id, $disk->path($file));
                $this->info("  downloaded $file");
            }
            $project->map_image_path = $file;
            $project->save();
            $added++;
        }
        $this->info("Projects: attached map images to $added projects.");
    }

    private function attachBlogPhotos(bool $force): void
    {
        $dir = public_path('images/blog');
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        foreach (BlogPost::all() as $post) {
            if (!$post->image_path) {
                continue;
            }
            $name = basename($post->image_path);
            $slug = pathinfo($name, PATHINFO_FILENAME);
            if (!isset($this->blogPhotos[$slug])) {
                continue;
            }
            $target = $dir . '/' . $name;
            if ($force || !file_exists($target)) {
                $this->download($this->blogPhotos[$slug], $target);
                $this->info("  downloaded $target");
            }
        }
        $this->info('Blog: photos ensured in public/images/blog/.');
    }

    private function download(string $unsplashId, string $target): void
    {
        $url = "https://images.unsplash.com/{$unsplashId}?w=1600&q=80&auto=format&fit=crop";
        $response = Http::timeout(60)->get($url);
        if ($response->failed()) {
            $this->error("  failed to download {$unsplashId}");
            return;
        }
        file_put_contents($target, $response->body());
    }
}
