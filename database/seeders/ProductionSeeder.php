<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\MissionVision;
use App\Models\MissionVisionItem;
use App\Models\Package;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceFeature;
use App\Models\ServicePoint;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * One-time production setup: permissions/roles, a fresh admin account with a random
 * password, and the site's real content (settings, packages, FAQs, etc.) exported from
 * the live working copy — no test customers, employees, purchases or messages.
 *
 * Run once via the web installer (public/deploy.php), never on a database that already
 * has real customer data.
 */
class ProductionSeeder extends Seeder
{
    private function seedDir(): string
    {
        return database_path('production-seed');
    }

    private function json(string $name): array
    {
        $path = $this->seedDir()."/$name.json";

        return file_exists($path) ? json_decode(file_get_contents($path), true) : [];
    }

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (DatabaseSeeder::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }
        $super = Role::findOrCreate('Super Admin', 'web');
        $super->syncPermissions(DatabaseSeeder::PERMISSIONS);

        $password = Str::password(14);
        $admin = User::firstOrCreate(
            ['email' => 'admin@sebalife.com'],
            ['name' => 'Super Admin', 'password' => $password, 'is_active' => true],
        );
        if (! $admin->wasRecentlyCreated) {
            $admin->update(['password' => $password]);
        }
        $admin->assignRole($super);

        $setting = $this->json('setting');
        if ($setting) {
            unset($setting['id'], $setting['created_at'], $setting['updated_at']);
            Setting::query()->first()?->delete();
            Setting::create($setting);
        }

        if (! Package::exists()) {
            foreach ($this->json('packages') as $row) {
                unset($row['id']);
                $row['features'] = json_decode($row['features'], true);
                $row['prices'] = json_decode($row['prices'], true);
                Package::create($row);
            }
        }

        if (! Faq::exists()) {
            foreach ($this->json('faqs') as $row) {
                unset($row['id']);
                Faq::create($row);
            }
        }

        if (! Review::exists()) {
            foreach ($this->json('reviews') as $row) {
                unset($row['id']);
                Review::create($row);
            }
        }

        if (! Banner::exists()) {
            foreach ($this->json('banners') as $row) {
                unset($row['id']);
                Banner::create($row);
            }
        }

        if (! AboutUs::exists()) {
            $row = $this->json('about_us');
            if ($row) {
                unset($row['id'], $row['created_at'], $row['updated_at']);
                AboutUs::create($row);
            }
        }

        if (! PaymentMethod::exists()) {
            foreach ($this->json('payment_methods') as $row) {
                unset($row['id']);
                PaymentMethod::create($row);
            }
        }

        if (! MissionVision::exists()) {
            foreach ($this->json('missions') as $row) {
                $items = $row['items'] ?? [];
                unset($row['id'], $row['items']);
                $mission = MissionVision::create($row);
                foreach ($items as $item) {
                    unset($item['id'], $item['mission_vision_id']);
                    $mission->items()->save(new MissionVisionItem($item));
                }
            }
        }

        if (! Service::exists()) {
            foreach ($this->json('services') as $row) {
                $features = $row['features'] ?? [];
                $points = $row['points'] ?? [];
                unset($row['id'], $row['features'], $row['points']);
                $service = Service::create($row);
                foreach ($features as $f) {
                    unset($f['id'], $f['service_id']);
                    $service->features()->save(new ServiceFeature($f));
                }
                foreach ($points as $p) {
                    unset($p['id'], $p['service_id']);
                    $service->points()->save(new ServicePoint($p));
                }
            }
        }

        $this->command?->line('');
        $this->command?->line('=== ADMIN LOGIN ===');
        $this->command?->line('Email:    admin@sebalife.com');
        $this->command?->line('Password: '.$password);
        $this->command?->line('===================');
    }
}
