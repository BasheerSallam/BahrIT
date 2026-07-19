<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $socialKeys = ['facebook', 'twitter', 'linkedin', 'instagram', 'youtube', 'tiktok', 'github', 'pinterest', 'reddit', 'snapchat', 'threads', 'telegram'];
            $social = [];
            foreach ($socialKeys as $key) {
                $social[$key] = Setting::get($key, '#');
            }
            $view->with('social', $social);

            $siteLogo = Setting::get('site_logo');
            $view->with('siteLogo', $siteLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($siteLogo)
                ? \Illuminate\Support\Facades\Storage::url($siteLogo)
                : asset('images/logo.png'));

            $headerLogoSetting = Setting::get('header_logo');
            $view->with('headerLogo', $headerLogoSetting && \Illuminate\Support\Facades\Storage::disk('public')->exists($headerLogoSetting)
                ? \Illuminate\Support\Facades\Storage::url($headerLogoSetting)
                : asset('images/logo-header.png'));
        });

        View::composer(['front.pages.contact', 'front.components.footer'], function ($view) {
            $locale = app()->getLocale();
            $view->with('settings', [
                'email' => Setting::get('email', 'info@bahrit.com'),
                'phone' => Setting::get('phone', '00967782788810'),
                'address' => Setting::get('address_' . $locale, $locale === 'ar' ? 'مأرب – اليمن' : 'Marib – Yemen'),
                'working_hours' => Setting::get('working_hours_' . $locale, $locale === 'ar' ? 'الأحد - الخميس: 10:00 ص - 8:00 م' : 'Sunday - Thursday: 10:00 AM - 8:00 PM'),
                'map_lat' => Setting::get('map_lat', '24.7136'),
                'map_lng' => Setting::get('map_lng', '46.6753'),
                'recaptcha_site_key' => Setting::get('recaptcha_site_key', ''),
            ]);
        });
    }
}
