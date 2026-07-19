<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Service;
use App\Models\Setting;
use App\Notifications\ContactMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Exceptions\HttpResponseException;

class ContactController extends Controller
{
    public function __invoke()
    {
        $services = Service::where('is_active', true)->orderBy('sort_order')->get();
        return view('front.pages.contact', compact('services'));
    }

    public function store(Request $request)
    {
        $key = 'contact-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            throw new HttpResponseException(
                back()->with('error', __('messages.rate_limit'))->withErrors(['rate_limit' => __('messages.rate_limit')])
            );
        }
        RateLimiter::hit($key, 60);

        if ($request->filled('website')) {
            return back()->with('success', __('messages.contact_success'));
        }

        $recaptchaSiteKey = \App\Models\Setting::get('recaptcha_site_key');
        $recaptchaSecretKey = \App\Models\Setting::get('recaptcha_secret_key');

        if ($recaptchaSiteKey && $recaptchaSecretKey) {
            $request->validate([
                'g-recaptcha-response' => 'required|string',
            ]);

            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecretKey,
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            if (!($response->json()['success'] ?? false)) {
                return back()->withErrors(['g-recaptcha-response' => __('messages.recaptcha_failed')]);
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'service' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $message = Message::create($validated);

        $adminEmail = Setting::get('email', config('mail.from.address'));
        Notification::route('mail', $adminEmail)
            ->notify(new ContactMessageNotification(
                $message->name,
                $message->email,
                $message->subject,
                $message->message,
                $message->service
            ));

        return back()->with('success', __('messages.contact_success'));
    }
}
