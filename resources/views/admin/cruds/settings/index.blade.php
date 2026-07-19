@extends('admin.layouts.app')

@section('title', __('messages.dashboard_settings'))
@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-800">@lang('messages.dashboard_settings')</h1>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="site_name_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.site_name') (AR)</label>
            <input type="text" name="site_name_ar" id="site_name_ar" value="{{ old('site_name_ar', $settings['site_name_ar']->value ?? __('messages.site_name')) }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="site_name_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.site_name') (EN)</label>
            <input type="text" name="site_name_en" id="site_name_en" value="{{ old('site_name_en', $settings['site_name_en']->value ?? 'Bahr Altechnology') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="site_tagline_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.site_tagline') (AR)</label>
            <input type="text" name="site_tagline_ar" id="site_tagline_ar" value="{{ old('site_tagline_ar', $settings['site_tagline_ar']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="site_tagline_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.site_tagline') (EN)</label>
            <input type="text" name="site_tagline_en" id="site_tagline_en" value="{{ old('site_tagline_en', $settings['site_tagline_en']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="about_short_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.about_short_label') (AR)</label>
            <textarea name="about_short_ar" id="about_short_ar" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('about_short_ar', $settings['about_short_ar']->value ?? '') }}</textarea>
        </div>
        <div>
            <label for="about_short_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.about_short_label') (EN)</label>
            <textarea name="about_short_en" id="about_short_en" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">{{ old('about_short_en', $settings['about_short_en']->value ?? '') }}</textarea>
        </div>
        <div>
            <label for="about_banner_subtitle_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.about_banner_subtitle') (AR)</label>
            <input type="text" name="about_banner_subtitle_ar" id="about_banner_subtitle_ar" value="{{ old('about_banner_subtitle_ar', $settings['about_banner_subtitle_ar']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="about_banner_subtitle_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.about_banner_subtitle') (EN)</label>
            <input type="text" name="about_banner_subtitle_en" id="about_banner_subtitle_en" value="{{ old('about_banner_subtitle_en', $settings['about_banner_subtitle_en']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="address_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.contact_address') (AR)</label>
            <input type="text" name="address_ar" id="address_ar" value="{{ old('address_ar', $settings['address_ar']->value ?? 'مأرب – اليمن') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="address_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.contact_address') (EN)</label>
            <input type="text" name="address_en" id="address_en" value="{{ old('address_en', $settings['address_en']->value ?? 'Marib – Yemen') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="working_hours_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.working_hours') (AR)</label>
            <input type="text" name="working_hours_ar" id="working_hours_ar" value="{{ old('working_hours_ar', $settings['working_hours_ar']->value ?? 'الأحد - الخميس: 10:00 ص - 8:00 م') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="working_hours_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.working_hours') (EN)</label>
            <input type="text" name="working_hours_en" id="working_hours_en" value="{{ old('working_hours_en', $settings['working_hours_en']->value ?? 'Sunday - Thursday: 10:00 AM - 8:00 PM') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.phone')</label>
            <input type="text" name="phone" id="phone" value="{{ old('phone', $settings['phone']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.contact_email')</label>
            <input type="email" name="email" id="email" value="{{ old('email', $settings['email']->value ?? 'info@bahrit.com') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">شعار الفوتر</label>
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if(!empty($settings['site_logo']->value) && Storage::disk('public')->exists($settings['site_logo']->value))
                        <img src="{{ Storage::url($settings['site_logo']->value) }}" alt="شعار الفوتر" class="max-w-full max-h-full object-contain">
                    @else
                        <img src="{{ asset('images/logo.png') }}" alt="شعار الفوتر" class="max-w-full max-h-full object-contain">
                    @endif
                </div>
                <div class="flex-1">
                    <input type="file" name="site_logo" id="site_logo" accept="image/png,image/jpeg,image/svg+xml,image/webp" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <p class="mt-1 text-xs text-gray-500">يدعم PNG, JPG, SVG, WebP. أقصى حجم 2MB</p>
                    @error('site_logo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-2">شعار الهيدر (أكبر حجماً)</label>
            <div class="flex items-center gap-4">
                <div class="w-24 h-24 rounded-lg border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if(!empty($settings['header_logo']->value) && Storage::disk('public')->exists($settings['header_logo']->value))
                        <img src="{{ Storage::url($settings['header_logo']->value) }}" alt="شعار الهيدر" class="max-w-full max-h-full object-contain">
                    @else
                        <img src="{{ asset('images/logo-header.png') }}" alt="شعار الهيدر" class="max-w-full max-h-full object-contain">
                    @endif
                </div>
                <div class="flex-1">
                    <input type="file" name="header_logo" id="header_logo" accept="image/png,image/jpeg,image/svg+xml,image/webp" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
                    <p class="mt-1 text-xs text-gray-500">يدعم PNG, JPG, SVG, WebP. أقصى حجم 2MB</p>
                    @error('header_logo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 pt-8 border-t border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">@lang('messages.social_media')</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="facebook" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.facebook')</label>
                <input type="url" name="facebook" id="facebook" value="{{ old('facebook', $settings['facebook']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="twitter" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.twitter')</label>
                <input type="url" name="twitter" id="twitter" value="{{ old('twitter', $settings['twitter']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="linkedin" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.linkedin')</label>
                <input type="url" name="linkedin" id="linkedin" value="{{ old('linkedin', $settings['linkedin']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="instagram" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.instagram')</label>
                <input type="url" name="instagram" id="instagram" value="{{ old('instagram', $settings['instagram']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="youtube" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.youtube')</label>
                <input type="url" name="youtube" id="youtube" value="{{ old('youtube', $settings['youtube']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="tiktok" class="block text-sm font-medium text-gray-700 mb-1">TikTok</label>
                <input type="url" name="tiktok" id="tiktok" value="{{ old('tiktok', $settings['tiktok']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="github" class="block text-sm font-medium text-gray-700 mb-1">GitHub</label>
                <input type="url" name="github" id="github" value="{{ old('github', $settings['github']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="pinterest" class="block text-sm font-medium text-gray-700 mb-1">Pinterest</label>
                <input type="url" name="pinterest" id="pinterest" value="{{ old('pinterest', $settings['pinterest']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="reddit" class="block text-sm font-medium text-gray-700 mb-1">Reddit</label>
                <input type="url" name="reddit" id="reddit" value="{{ old('reddit', $settings['reddit']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="snapchat" class="block text-sm font-medium text-gray-700 mb-1">Snapchat</label>
                <input type="url" name="snapchat" id="snapchat" value="{{ old('snapchat', $settings['snapchat']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="threads" class="block text-sm font-medium text-gray-700 mb-1">Threads</label>
                <input type="url" name="threads" id="threads" value="{{ old('threads', $settings['threads']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="telegram" class="block text-sm font-medium text-gray-700 mb-1">Telegram</label>
                <input type="url" name="telegram" id="telegram" value="{{ old('telegram', $settings['telegram']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
        </div>
    </div>

    <div class="mt-8 pt-8 border-t border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">@lang('messages.map_settings')</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="map_lat" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.map_latitude')</label>
                <input type="text" name="map_lat" id="map_lat" value="{{ old('map_lat', $settings['map_lat']->value ?? '24.7136') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" placeholder="24.7136">
            </div>
            <div>
                <label for="map_lng" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.map_longitude')</label>
                <input type="text" name="map_lng" id="map_lng" value="{{ old('map_lng', $settings['map_lng']->value ?? '46.6753') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500" placeholder="46.6753">
            </div>
        </div>
    </div>

    <div class="mt-8 pt-8 border-t border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">@lang('messages.seo_tracking')</h2>
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label for="head_code" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.head_code')</label>
                <textarea name="head_code" id="head_code" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ old('head_code', $settings['head_code']->value ?? '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Google Analytics, Ads, Ahrefs, Search Console, Pixel</p>
            </div>
            <div>
                <label for="body_code" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.body_code')</label>
                <textarea name="body_code" id="body_code" rows="3" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ old('body_code', $settings['body_code']->value ?? '') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">GTM (noscript), chat widgets</p>
            </div>
        </div>
    </div>

    <div class="mt-8 pt-8 border-t border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">@lang('messages.chatbot_settings')</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex items-center">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="chatbot_enabled" value="1" {{ old('chatbot_enabled', $settings['chatbot_enabled']->value ?? '1') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-300 focus:ring focus:ring-primary-200 focus:ring-opacity-50">
                    <span class="text-sm text-gray-700">@lang('messages.chatbot_enabled')</span>
                </label>
            </div>
            <div>
                <label for="chatbot_gemini_key" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_gemini_key')</label>
                <input type="password" name="chatbot_gemini_key" id="chatbot_gemini_key" value="{{ old('chatbot_gemini_key', $settings['chatbot_gemini_key']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">
            </div>
            <div>
                <label for="chatbot_model" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_model')</label>
                <input type="text" name="chatbot_model" id="chatbot_model" value="{{ old('chatbot_model', $settings['chatbot_model']->value ?? 'gemini-2.0-flash') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm">
            </div>
            <div>
                <label for="chatbot_title_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_title') (AR)</label>
                <input type="text" name="chatbot_title_ar" id="chatbot_title_ar" value="{{ old('chatbot_title_ar', $settings['chatbot_title_ar']->value ?? 'المساعد الذكي') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="chatbot_title_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_title') (EN)</label>
                <input type="text" name="chatbot_title_en" id="chatbot_title_en" value="{{ old('chatbot_title_en', $settings['chatbot_title_en']->value ?? 'AI Assistant') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="chatbot_welcome_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_welcome') (AR)</label>
                <input type="text" name="chatbot_welcome_ar" id="chatbot_welcome_ar" value="{{ old('chatbot_welcome_ar', $settings['chatbot_welcome_ar']->value ?? 'مرحباً! أنا مساعد بحر الذكي. كيف يمكنني مساعدتك اليوم؟') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="chatbot_welcome_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_welcome') (EN)</label>
                <input type="text" name="chatbot_welcome_en" id="chatbot_welcome_en" value="{{ old('chatbot_welcome_en', $settings['chatbot_welcome_en']->value ?? 'Hello! I am Bahr AI Assistant. How can I help you today?') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div class="md:col-span-2">
                <label for="chatbot_system_prompt_ar" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_system_prompt') (AR)</label>
                <textarea name="chatbot_system_prompt_ar" id="chatbot_system_prompt_ar" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ old('chatbot_system_prompt_ar', $settings['chatbot_system_prompt_ar']->value ?? '') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label for="chatbot_system_prompt_en" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.chatbot_system_prompt') (EN)</label>
                <textarea name="chatbot_system_prompt_en" id="chatbot_system_prompt_en" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 font-mono text-sm">{{ old('chatbot_system_prompt_en', $settings['chatbot_system_prompt_en']->value ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="mt-8 pt-8 border-t border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-6">@lang('messages.recaptcha_settings')</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="recaptcha_site_key" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.recaptcha_site_key')</label>
                <input type="text" name="recaptcha_site_key" id="recaptcha_site_key" value="{{ old('recaptcha_site_key', $settings['recaptcha_site_key']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
            <div>
                <label for="recaptcha_secret_key" class="block text-sm font-medium text-gray-700 mb-1">@lang('messages.recaptcha_secret_key')</label>
                <input type="text" name="recaptcha_secret_key" id="recaptcha_secret_key" value="{{ old('recaptcha_secret_key', $settings['recaptcha_secret_key']->value ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500">
            </div>
        </div>
    </div>

    <div class="mt-6">
        <button type="submit" class="px-4 py-2 bg-primary-500 text-white rounded-md hover:bg-primary-600 text-sm">@lang('messages.save')</button>
    </div>
</form>
@endsection
