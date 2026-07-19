<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends BaseController
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.cruds.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'site_name_ar' => 'nullable|string|max:255',
            'site_name_en' => 'nullable|string|max:255',
            'site_tagline_ar' => 'nullable|string|max:500',
            'site_tagline_en' => 'nullable|string|max:500',
            'address_ar' => 'nullable|string|max:500',
            'address_en' => 'nullable|string|max:500',
            'working_hours_ar' => 'nullable|string|max:500',
            'working_hours_en' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'facebook' => 'nullable|url|max:500',
            'twitter' => 'nullable|url|max:500',
            'linkedin' => 'nullable|url|max:500',
            'instagram' => 'nullable|url|max:500',
            'youtube' => 'nullable|url|max:500',
            'tiktok' => 'nullable|url|max:500',
            'github' => 'nullable|url|max:500',
            'pinterest' => 'nullable|url|max:500',
            'reddit' => 'nullable|url|max:500',
            'snapchat' => 'nullable|url|max:500',
            'threads' => 'nullable|url|max:500',
            'telegram' => 'nullable|url|max:500',
            'about_short_ar' => 'nullable|string',
            'about_short_en' => 'nullable|string',
            'about_banner_subtitle_ar' => 'nullable|string|max:500',
            'about_banner_subtitle_en' => 'nullable|string|max:500',
            'map_lat' => 'nullable|string|max:50',
            'map_lng' => 'nullable|string|max:50',
            'recaptcha_site_key' => 'nullable|string|max:500',
            'recaptcha_secret_key' => 'nullable|string|max:500',
            'head_code' => 'nullable|string',
            'body_code' => 'nullable|string',
            'chatbot_enabled' => 'nullable|string',
            'chatbot_gemini_key' => 'nullable|string|max:500',
            'chatbot_model' => 'nullable|string|max:100',
            'chatbot_title_ar' => 'nullable|string|max:255',
            'chatbot_title_en' => 'nullable|string|max:255',
            'chatbot_welcome_ar' => 'nullable|string|max:500',
            'chatbot_welcome_en' => 'nullable|string|max:500',
            'chatbot_system_prompt_ar' => 'nullable|string',
            'chatbot_system_prompt_en' => 'nullable|string',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
        ]);

        $imageKeys = ['site_logo', 'header_logo'];

        $data['chatbot_enabled'] = $request->has('chatbot_enabled') ? '1' : '0';

        foreach ($data as $key => $value) {
            if (in_array($key, $imageKeys)) continue;
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'type' => 'text']
            );
        }

        foreach ($imageKeys as $key) {
            if ($request->hasFile($key)) {
                $path = upload_optimized_image($request->file($key), 'logos');
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $path, 'type' => 'image']
                );
            }
        }

        $this->logCustom('update_settings', 'Updated site settings');

        clear_frontend_cache();

        return redirect()->route('admin.settings.index')->with('success', __('messages.settings_updated'));
    }
}
