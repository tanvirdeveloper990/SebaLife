<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AboutUs;
use App\Models\Banner;
use App\Models\Faq;
use App\Models\MissionVision;
use App\Models\Package;
use App\Models\PaymentMethod;
use App\Models\Review;
use App\Models\Service;
use Illuminate\Contracts\View\View;

/** Public website pages. `$site` and `$navServices` are shared by the view composer in AppServiceProvider. */
class PageController extends Controller
{
    /** Service cards shown on the home page; more than this adds a "View all services" button. */
    private const HOME_SERVICES = 8;

    public function home(): View
    {
        return view('site.home', [
            'banners' => Banner::where('status', true)->latest()->get(),
            'about' => AboutUs::current(),
            'services' => $this->activeServices()->take(self::HOME_SERVICES)->get(),
            'moreServices' => $this->activeServices()->count() > self::HOME_SERVICES,
            'packages' => $this->packages(),
            'faqs' => Faq::where('status', true)->oldest()->get(),
            'reviews' => Review::where('status', true)->latest()->get(),
        ]);
    }

    public function services(): View
    {
        return view('site.services', ['services' => $this->activeServices()->get()]);
    }

    public function faq(): View
    {
        return view('site.faq', ['faqs' => Faq::where('status', true)->oldest()->get()]);
    }

    public function about(): View
    {
        return view('site.about', ['about' => AboutUs::current()]);
    }

    public function mission(): View
    {
        return view('site.mission', [
            'missions' => MissionVision::with('items')->where('status', true)->oldest()->get(),
        ]);
    }

    public function membership(): View
    {
        return view('site.membership', [
            'packages' => $this->packages(),
            'paymentMethods' => PaymentMethod::where('status', true)->oldest()->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact');
    }

    public function service(string $slug): View
    {
        $service = Service::with('features', 'points')->where('status', true)->where('slug', $slug)->firstOrFail();

        return view('site.service', ['service' => $service]);
    }

    private function activeServices()
    {
        return Service::where('status', true)->orderBy('id');
    }

    private function packages()
    {
        return Package::where('status', true)->orderBy('sort_order')->orderBy('id')->get();
    }
}
