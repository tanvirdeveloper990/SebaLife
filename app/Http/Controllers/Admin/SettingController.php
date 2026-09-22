<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    private const FILES = ['header_logo', 'footer_logo', 'favicon', 'mission_banner'];

    public function show(): JsonResponse
    {
        return response()->json(['setting' => Setting::current()]);
    }

    /** Public branding info (used by the login page). */
    public function branding(): JsonResponse
    {
        $s = Setting::current();

        return response()->json(['setting' => $s->only([
            'company_name', 'copyright', 'header_logo_url', 'footer_logo_url', 'favicon_url',
        ])]);
    }

    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:1000'],
            'office_days' => ['nullable', 'string', 'max:100'],
            'office_hours' => ['nullable', 'string', 'max:100'],
            'google_maps' => ['nullable', 'string', 'max:2000'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:255'],
            'copyright' => ['nullable', 'string', 'max:255'],
            'footer_description' => ['nullable', 'string', 'max:400'],
            'header_logo' => ['nullable', 'image', 'max:2048'],
            'footer_logo' => ['nullable', 'image', 'max:2048'],
            'mission_banner' => ['nullable', 'image', 'max:4096'],
            'favicon' => ['nullable', 'file', 'mimes:png,ico,jpg,jpeg,svg,webp', 'max:1024'],

            'commission_monthly_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'commission_other_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'health_point_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'health_point_value' => ['required', 'numeric', 'min:0.01'],
            'health_point_expiry_days' => ['required', 'integer', 'min:1', 'max:365'],
            'health_point_terms' => ['nullable', 'string', 'max:3000'],

            'sslcommerz_store_id' => ['nullable', 'string', 'max:255'],
            'sslcommerz_store_password' => ['nullable', 'string', 'max:255'],
            'sslcommerz_sandbox' => ['boolean'],
        ]);

        // Accept either the bare embed URL or the full <iframe> snippet; store only a Google Maps embed URL.
        $maps = trim((string) ($data['google_maps'] ?? ''));
        if (preg_match('/src=(["\'])(.*?)\1/i', $maps, $m)) {
            $maps = html_entity_decode($m[2]);
        }
        if ($maps !== '' && ! preg_match('#^https://(www\.google\.com|maps\.google\.com)/maps#i', $maps)) {
            throw ValidationException::withMessages(['google_maps' => 'Please enter a valid Google Maps embed link.']);
        }
        $data['google_maps'] = $maps ?: null;

        $setting = Setting::current();

        foreach (self::FILES as $field) {
            if ($request->hasFile($field)) {
                $old = $setting->$field;
                if ($old && ! str_starts_with($old, 'images/')) {
                    Storage::disk('public')->delete($old);
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            } else {
                unset($data[$field]);
            }
        }

        $setting->update($data);

        return response()->json(['setting' => $setting->fresh(), 'message' => 'Settings updated.']);
    }

    /** Text + image content for the public Membership page (hero banner, payment section header, closing CTA). */
    public function updateMembershipContent(Request $request): JsonResponse
    {
        $data = $request->validate([
            'membership_hero_badge' => ['nullable', 'string', 'max:60'],
            'membership_hero_title_prefix' => ['nullable', 'string', 'max:60'],
            'membership_hero_title_highlight' => ['nullable', 'string', 'max:60'],
            'membership_hero_title_suffix' => ['nullable', 'string', 'max:60'],
            'membership_hero_description' => ['nullable', 'string', 'max:600'],
            'membership_hero_image' => ['nullable', 'image', 'max:4096'],
            'membership_hero_sticker_line1' => ['nullable', 'string', 'max:60'],
            'membership_hero_sticker_line2' => ['nullable', 'string', 'max:60'],
            'membership_benefit1_label' => ['nullable', 'string', 'max:40'],
            'membership_benefit2_label' => ['nullable', 'string', 'max:40'],
            'membership_benefit3_label' => ['nullable', 'string', 'max:40'],
            'membership_benefit4_label' => ['nullable', 'string', 'max:40'],

            'payment_badge' => ['nullable', 'string', 'max:60'],
            'payment_title' => ['nullable', 'string', 'max:150'],
            'payment_subtitle' => ['nullable', 'string', 'max:500'],
            'membership_cta_title' => ['nullable', 'string', 'max:150'],
            'membership_cta_subtitle' => ['nullable', 'string', 'max:500'],
            'membership_cta_button_text' => ['nullable', 'string', 'max:60'],
            'membership_cta_button_link' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = Setting::current();

        if ($request->hasFile('membership_hero_image')) {
            if ($setting->membership_hero_image) {
                Storage::disk('public')->delete($setting->membership_hero_image);
            }
            $data['membership_hero_image'] = $request->file('membership_hero_image')->store('settings', 'public');
        } else {
            unset($data['membership_hero_image']);
        }

        $setting->update($data);

        return response()->json(['setting' => $setting->fresh(), 'message' => 'Membership page updated.']);
    }
}