<?php

namespace Tests\Feature;

use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Faq;
use App\Models\MissionVision;
use App\Models\Package;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    private function content(): void
    {
        Setting::create(['company_name' => 'Acme Health', 'email' => 'hi@acme.test', 'phone' => '+880 1711-222333',
            'address' => 'Gopalganj Sadar', 'facebook' => 'https://facebook.com/acme', 'whatsapp' => '8801711222333', 'copyright' => '© Acme Copyright']);
        AboutUs::create(['title1' => 'Who We', 'title2' => 'Are', 'description' => "Lead paragraph here.\n\nSecond para.\n\nLast para.",
            'badge_title' => 'Badge One', 'badge_subtitle' => 'Badge Two', 'card1_count' => '24/7', 'card1_text' => 'Doc Text']);
        Banner::create(['banner_image' => 'banners/x.jpg', 'status' => true]);
        Banner::create(['banner_image' => 'banners/hidden.jpg', 'status' => false]);
        Faq::create(['question' => 'Why Q1?', 'answer' => 'Because A1.', 'status' => true]);
        Faq::create(['question' => 'Hidden Q?', 'answer' => 'Nope.', 'status' => false]);
        Review::create(['name' => 'Tayaba Akter', 'rating' => 4, 'text' => 'Great service review', 'status' => true]);
        Package::create(['name' => 'Silver Plus', 'tagline' => 'Tag silver', 'description' => 'Desc silver', 'theme' => 'silver',
            'features' => ['Feature Alpha', 'Feature Beta'], 'prices' => [['duration' => '1 Month', 'single' => '৳ 111', 'joint' => '৳ 222', 'family' => '৳ 333']]]);
        Package::create(['name' => 'Gold Max', 'theme' => 'gold', 'features' => ['Gold Feature'], 'prices' => []]);

        $svc = Service::create(['title' => 'Home Services', 'slug' => 'home-services', 'hero_title' => 'Caregivers Home', 'hero_text' => 'Hero words',
            'button_text' => 'Request Now', 'overview_title' => 'Service Overview', 'overview_description' => "Para one.\n\nPara two.",
            'features_title' => 'Key Features', 'why_title' => 'Why Choose Us Today', 'status' => true]);
        $svc->features()->create(['title' => 'Feat Title', 'text' => 'Feat text', 'color' => '#e53935']);
        $svc->points()->create(['text' => 'Point text one']);
        Service::create(['title' => 'Hidden Service', 'slug' => 'hidden', 'status' => false]);

        $mv = MissionVision::create(['title' => 'Our Mission', 'description' => 'Mission desc', 'focus_title' => 'Focus Heading', 'status' => true]);
        $mv->items()->create(['title' => 'Item Title', 'text' => 'Item text', 'color' => '#3a9d23']);
        MissionVision::create(['title' => 'Our Vision', 'description' => 'Vision desc', 'focus_title' => 'Vision Focus', 'status' => true]);
    }

    public function test_every_public_page_renders_with_admin_data(): void
    {
        $this->content();

        $this->get('/')->assertOk()
            ->assertSee('Acme Health', false)->assertSee('+880 1711-222333', false)->assertSee('hi@acme.test', false)
            ->assertSee('https://facebook.com/acme', false)->assertSee('wa.me/8801711222333', false)->assertSee('© Acme Copyright', false)
            ->assertSee('banners/x.jpg', false)->assertDontSee('banners/hidden.jpg', false)
            ->assertSee('Badge One', false)->assertSee('Lead paragraph here.', false)->assertSee('Doc Text', false)
            ->assertSee('Home Services', false)->assertDontSee('Hidden Service', false)
            ->assertSee('Silver Plus', false)->assertSee('Feature Beta', false)->assertSee('৳ 222', false)->assertSee('Gold Max', false)
            ->assertSee('Why Q1?', false)->assertDontSee('Hidden Q?', false)
            ->assertSee('Tayaba Akter', false)->assertSee('Great service review', false)
            ->assertSee(route('service', 'home-services'), false)
            ->assertSee('/customer/login', false)->assertSee(route('register'), false);

        $this->get('/about-us')->assertOk()->assertSee('Badge Two', false)->assertSee('Breadcrumb', false);
        $this->get('/membership')->assertOk()->assertSee('Silver Plus', false)->assertSee('Gold Max', false);
        $this->get('/mission-vision')->assertOk()->assertSee('Focus Heading', false)->assertSee('Item Title', false)->assertSee('Vision Focus', false);
        $this->get('/contact')->assertOk()->assertSee('Gopalganj Sadar', false)->assertDontSee('flysafe', false);
        $this->get('/register')->assertOk()->assertSee('Reference ID', false);
        $this->get('/services/home-services')->assertOk()
            ->assertSee('Caregivers Home', false)->assertSee('Hero words', false)->assertSee('Request Now', false)
            ->assertSee('Para two.', false)->assertSee('Feat Title', false)->assertSee('#e53935', false)->assertSee('Point text one', false);
        $this->get('/services/hidden')->assertNotFound();
    }

    public function test_faq_is_on_home_and_on_its_own_page(): void
    {
        $this->content();

        $this->get('/faq')->assertOk()->assertSee('Why Q1?', false)->assertSee('Because A1.', false)->assertDontSee('Hidden Q?', false);
        $this->get('/')->assertSee('Because A1.', false)->assertSee(route('faq'), false);
    }

    public function test_home_shows_eight_services_and_a_view_all_link_only_when_there_are_more(): void
    {
        foreach (range(1, 8) as $i) {
            Service::create(['title' => "Svc $i", 'slug' => "svc-$i", 'status' => true]);
        }
        $this->get('/')->assertOk()->assertDontSee('View all services', false);

        Service::create(['title' => 'Svc 9', 'slug' => 'svc-9', 'status' => true]);
        $home = $this->get('/')->assertSee('View all services', false)->assertSee(route('services'), false);
        $this->assertSame(8, substr_count($home->getContent(), 'class="svc-card'));

        $all = $this->get('/services')->assertOk()->assertDontSee('View all services', false);
        $this->assertSame(9, substr_count($all->getContent(), 'class="svc-card'));
    }

    public function test_pages_render_on_an_empty_database(): void
    {
        foreach (['/', '/services', '/faq', '/about-us', '/membership', '/mission-vision', '/contact', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_admin_receives_contact_messages_and_can_read_and_delete_them(): void
    {
        $this->post('/contact', ['name' => 'Karim', 'phone' => '0171', 'email' => 'k@x.co', 'subject' => 'Membership Inquiry', 'message' => 'Need info'])->assertRedirect();

        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@sebalife.com')->first());

        $this->getJson('/admin/api/messages')->assertOk()->assertJsonPath('unread', 1)->assertJsonPath('data.0.name', 'Karim');
        $id = ContactMessage::first()->id;
        $this->postJson("/admin/api/messages/$id/read")->assertOk();
        $this->getJson('/admin/api/messages')->assertJsonPath('unread', 0);
        $this->deleteJson("/admin/api/messages/$id")->assertOk();
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_map_falls_back_to_address_and_hides_when_nothing_is_set(): void
    {
        Setting::create(['company_name' => 'Acme']);
        $this->get('/contact')->assertOk()->assertDontSee('<iframe', false);

        Setting::first()->update(['address' => 'Gopalganj Sadar']);
        $this->get('/contact')->assertSee('maps?q=Gopalganj+Sadar&amp;output=embed', false);

        Setting::first()->update(['google_maps' => 'https://www.google.com/maps/embed?pb=abc']);
        $this->get('/contact')->assertSee('maps/embed?pb=abc', false);
    }

    public function test_mission_page_uses_banner_from_settings(): void
    {
        Setting::create(['company_name' => 'Acme', 'mission_banner' => 'settings/hero.jpg']);
        $this->get('/mission-vision')->assertOk()->assertSee('storage/settings/hero.jpg', false);
    }

    public function test_contact_form_stores_message_locally(): void
    {
        $this->post('/contact', ['name' => 'A', 'phone' => '017', 'email' => 'a@b.co', 'subject' => 'Membership Inquiry', 'message' => 'Hello'])
            ->assertRedirect(route('contact'))->assertSessionHas('sent');
        $this->assertSame(1, ContactMessage::count());
    }

    public function test_login_dropdown_has_no_duplicate_become_a_member_and_links_employee_to_registration(): void
    {
        $home = $this->get('/')->assertOk()->getContent();

        // the standalone header button stays, but the dropdown's own "Become a Member" entry is gone
        $this->assertStringContainsString('Become a Member</a>', $home);
        $this->assertStringNotContainsString('Join SEBA Life today', $home);
        $this->assertStringContainsString(route('employee.register'), $home);
        $this->assertStringContainsString('Employee Registration', $home);
        $this->assertStringNotContainsString('For SEBA Life staff', $home);
    }

    public function test_register_page_lists_districts_for_the_cascading_select(): void
    {
        $this->get('/register')->assertOk()->assertSee('Select District', false)->assertSee('Dhaka</option>', false)->assertSee('Add Nominee', false);
    }

    public function test_header_shows_the_logged_in_customers_name_instead_of_login_and_become_a_member(): void
    {
        Setting::create(['company_name' => 'Acme']);
        $customer = Customer::create(['name' => 'Karim Uddin', 'email' => 'karim@x.com', 'phone' => '017', 'password' => 'secret123']);

        $this->get('/')->assertOk()->assertSee('Become a Member</a>', false)->assertDontSee('Karim Uddin', false);

        $this->actingAs($customer, 'customer');
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('Karim Uddin', $home);
        $this->assertStringNotContainsString('Become a Member</a>', $home);
        $this->assertStringContainsString($customer->card_number, $home);
    }

    public function test_header_shows_the_logged_in_employees_name_and_code(): void
    {
        Setting::create(['company_name' => 'Acme']);
        $employee = Employee::create(['name' => 'Rahim Staff', 'email' => 'rahim@x.com', 'password' => 'secret123']);

        $this->actingAs($employee, 'employee');
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('Rahim Staff', $home);
        $this->assertStringContainsString($employee->employee_code, $home);
        $this->assertStringContainsString('Employee Panel', $home);
        $this->assertStringNotContainsString('Become a Member</a>', $home);
    }
}
