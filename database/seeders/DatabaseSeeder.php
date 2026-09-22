<?php

namespace Database\Seeders;

use App\Models\AboutUs;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    public const PERMISSIONS = [
        'dashboard.view',
        'users.view', 'users.create', 'users.edit', 'users.delete',
        'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
        'banners.view', 'banners.create', 'banners.edit', 'banners.delete',
        'faqs.view', 'faqs.create', 'faqs.edit', 'faqs.delete',
        'reviews.view', 'reviews.create', 'reviews.edit', 'reviews.delete',
        'missions.view', 'missions.create', 'missions.edit', 'missions.delete',
        'services.view', 'services.create', 'services.edit', 'services.delete',
        'packages.view', 'packages.create', 'packages.edit', 'packages.delete',
        'payment-methods.view', 'payment-methods.create', 'payment-methods.edit', 'payment-methods.delete',
        'employees.view', 'employees.create', 'employees.edit', 'employees.delete',
        'customers.view', 'customers.create', 'customers.edit', 'customers.delete',
        'purchases.view', 'purchases.create',
        'commissions.view', 'commissions.manage',
        'health-points.view', 'health-points.manage',
        'messages.view', 'messages.delete',
        'about.view', 'about.update',
        'settings.view', 'settings.update',
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (self::PERMISSIONS as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $super = Role::findOrCreate('Super Admin', 'web');
        $super->syncPermissions(self::PERMISSIONS);

        $admin = User::firstOrCreate(
            ['email' => 'admin@sebalife.com'],
            ['name' => 'Super Admin', 'password' => 'password', 'is_active' => true],
        );
        $admin->assignRole($super);

        if (! AboutUs::exists()) {
            AboutUs::create([
                'title1' => 'Who We',
                'title2' => 'Are',
                'description' => "Seba Life is a healthcare support platform dedicated to making essential healthcare services more accessible, affordable, and convenient for individuals and families across Bangladesh.\n\nWe understand that healthcare needs can arise anytime, and getting the right support during emergencies or medical situations is not always easy. Seba Life provides a simple healthcare solution by connecting members with 24/7 doctor consultation, emergency blood assistance, hospital cashback benefits, and healthcare support services through affordable membership plans.\n\nOur goal is to provide reliable healthcare assistance that helps people feel more secure about their health and their family's wellbeing. Through our membership-based healthcare services, we aim to make quality healthcare support available whenever it is needed.\n\nWith Seba Life, healthcare support is not only about treatment, it is about being there for you and your family when it matters most.",
                'badge_title' => "Your Family's",
                'badge_subtitle' => 'Health Partner',
                'card1_count' => '24/7', 'card1_text' => 'Doctor Consultation',
                'card2_count' => '24/7', 'card2_text' => 'Blood Assistance',
                'card3_count' => 'Hospital', 'card3_text' => 'Cashback Benefits',
                'card4_count' => 'Health Point', 'card4_text' => 'Healthcare Benefits',
            ]);
        }

        Setting::firstOrCreate([], [
            'company_name' => 'SebaLife',
            'email' => 'info@sebalife.com',
            'phone' => '+880 1700-000000',
            'address' => 'Dhaka, Bangladesh',
            'copyright' => '© '.date('Y').' SebaLife. All rights reserved.',
        ]);
        $this->seedWebsiteDefaults();
    }

    /** Starter content taken from the website design; only inserted into empty tables. */
    private function seedWebsiteDefaults(): void
    {
        if (! Package::exists()) {
            $prices = fn () => collect(['1 Month', '3 Months', '6 Months', '12 Months'])
                ->map(fn ($d) => ['duration' => $d, 'single' => '৳ XXX', 'joint' => '৳ XXX', 'family' => '৳ XXX'])->all();

            Package::create([
                'name' => 'Silver Package', 'theme' => 'silver', 'sort_order' => 1,
                'tagline' => 'Affordable Healthcare Support For Everyday Needs',
                'description' => 'The Silver Package is designed for individuals and families who want reliable healthcare support at an affordable price.',
                'features' => ['24/7 Doctor Consultation', '24/7 Blood Assistance', 'Hospital Cashback Benefit', 'Health Point Benefits'],
                'prices' => $prices(),
            ]);
            Package::create([
                'name' => 'Gold Package', 'theme' => 'gold', 'sort_order' => 2,
                'tagline' => 'Premium Healthcare Protection For You And Your Family',
                'description' => 'The Gold Package provides enhanced healthcare benefits with higher coverage and additional support for members.',
                'features' => ['Everything in Silver Package', 'Enhanced Hospital Cashback', 'Priority Healthcare Support', 'Extended Family Benefits'],
                'prices' => $prices(),
            ]);
        }

        if (! Faq::exists()) {
            foreach ([
            ['What is SEBA Life?', 'SEBA Life is a healthcare support platform that gives members access to doctor consultation, blood assistance, hospital cashback and health point benefits through a membership.'],
            ['How do I become a member?', 'Choose a membership plan and contact our team, or use the Login menu and select Become a Member.'],
            ['Can my family use the membership?', 'Family plans are designed to extend benefits to your loved ones. Replace this answer with your exact family coverage rules.'],
            ['How can I reach SEBA Life?', 'Use the Contact Us section below, call us, or message us on WhatsApp using the green button on this page.'],
            ] as [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'status' => true]);
            }
        }

        if (! Review::exists()) {
            foreach ([
            ['Tayaba Akter', 'The 24/7 doctor consultation is a real relief. I got clear medical advice at midnight without rushing to a clinic.'],
            ['Nusrat Jahan', 'When we urgently needed blood for a family member, the team responded quickly and guided us at every step.'],
            ['Jui Akter', 'The hospital cashback saved us money on a large bill. The membership has been worth it for our whole family.'],
            ['Farhana Islam', 'Friendly, professional support every time I call. It feels good to have a healthcare partner I can rely on.'],
            ['Rahim Uddin', 'Getting started was simple and the team explained every benefit clearly. Highly recommended for families.'],
            ['Shirin Sultana', 'Priority support made a big difference during a stressful time. I would recommend this membership to anyone.'],
            ] as [$name, $text]) {
                Review::create(['name' => $name, 'rating' => 5, 'text' => $text, 'status' => true]);
            }
        }
    }
}
