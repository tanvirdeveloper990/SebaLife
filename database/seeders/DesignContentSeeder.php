<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\MissionVision;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Loads the demo content of the original website design (database/seeders/design)
 * into the admin-managed tables. Safe to re-run: existing rows are matched by
 * title/question/name and never overwritten, and settings are only filled when empty.
 *
 *   php artisan db:seed --class=DesignContentSeeder
 */
class DesignContentSeeder extends Seeder
{
    private array $data;

    public function run(): void
    {
        $dir = database_path('seeders/design');
        $this->data = json_decode(File::get("$dir/data.json"), true);

        foreach (File::allFiles("$dir/assets") as $file) {
            Storage::disk('public')->put('design/'.str_replace('\\', '/', $file->getRelativePathname()), File::get($file->getPathname()));
        }

        $this->settings();
        $this->about();
        $this->banner();
        $this->services();
        $this->missions();
        $this->faqs();
        $this->reviews();
    }

    private function settings(): void
    {
        $s = Setting::current();
        $defaults = [
            'company_name' => 'SEBA Life', 'email' => 'info@sebalife.com', 'phone' => '+880 1700-000000',
            'address' => 'Dhaka, Bangladesh', 'whatsapp' => '8801700000000',
            'office_days' => 'Saturday – Thursday', 'office_hours' => '9AM – 6PM',
        ];
        foreach ($defaults as $key => $value) {
            if (blank($s->$key)) {
                $s->$key = $value;
            }
        }
        if (blank($s->mission_banner)) {
            $s->mission_banner = 'design/about/banner.jpg';
        }
        $s->save();
    }

    private function about(): void
    {
        $about = AboutUs::current();
        $d = $this->data['about'];

        if (blank($about->about_image)) {
            $about->about_image = 'design/'.$d['image'];
        }
        foreach ($d['cards'] as $i => $card) {
            $n = $i + 1;
            foreach (['image' => 'design/'.$card['icon'], 'count' => $card['count'], 'text' => $card['text']] as $field => $value) {
                if (blank($about->{"card{$n}_$field"})) {
                    $about->{"card{$n}_$field"} = $value;
                }
            }
        }
        $about->save();
    }

    private function banner(): void
    {
        Banner::firstOrCreate(['banner_image' => 'design/'.$this->data['banner']], ['status' => true]);
    }

    private function services(): void
    {
        $images = $this->data['service_images'];
        $detail = $this->data['service_detail'];

        foreach ($this->data['service_titles'] as $i => $title) {
            if (Service::where('title', $title)->exists()) {
                continue;
            }

            $attrs = [
                'title' => $title, 'slug' => $this->slug($title), 'status' => true,
                'card_image' => 'design/'.$images[$i % count($images)],
            ];
            $isDetailed = $title === $detail['hero_title'];
            $service = Service::create($attrs + ($isDetailed ? [
                'hero_title' => $detail['hero_title'], 'hero_text' => $detail['hero_text'], 'button_text' => $detail['button_text'],
                'overview_title' => $detail['overview_title'], 'overview_description' => implode("\n\n", $detail['overview_paras']),
                'overview_image' => 'design/'.$detail['overview_image'],
                'features_title' => $detail['features_title'], 'why_title' => $detail['why_title'], 'why_image' => 'design/'.$detail['why_image'],
            ] : ['hero_title' => $title]));

            if ($isDetailed) {
                foreach ($detail['features'] as $n => $f) {
                    $service->features()->create(['title' => $f['title'], 'text' => $f['text'], 'color' => $f['color'],
                        'icon' => $f['icon'] ? 'design/'.$f['icon'] : null, 'sort_order' => $n]);
                }
                foreach ($detail['points'] as $n => $text) {
                    $service->points()->create(['text' => $text, 'sort_order' => $n]);
                }
            }
        }
    }

    private function missions(): void
    {
        foreach ($this->data['missions'] as $m) {
            if (MissionVision::where('title', $m['title'])->exists()) {
                continue;
            }
            $mv = MissionVision::create(['title' => $m['title'], 'description' => $m['description'],
                'focus_title' => $m['focus_title'], 'image' => 'design/'.$m['image'], 'status' => true]);
            foreach ($m['items'] as $n => $item) {
                $mv->items()->create(['title' => $item['title'], 'text' => $item['text'], 'color' => $item['color'],
                    'icon' => $item['icon'] ? 'design/'.$item['icon'] : null, 'sort_order' => $n]);
            }
        }
    }

    private function faqs(): void
    {
        foreach ($this->data['faqs'] as [$q, $a]) {
            Faq::firstOrCreate(['question' => $q], ['answer' => $a, 'status' => true]);
        }
    }

    private function reviews(): void
    {
        foreach ($this->data['reviews'] as [$name, $text]) {
            Review::firstOrCreate(['name' => $name], ['rating' => 5, 'text' => $text, 'status' => true]);
        }
    }

    private function slug(string $title): string
    {
        $base = Str::slug($title) ?: 'service';
        $slug = $base;
        for ($i = 2; Service::where('slug', $slug)->exists(); $i++) {
            $slug = "$base-$i";
        }

        return $slug;
    }
}
