<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Leadership;
use App\Support\MailSettings;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public const SECTIONS = [
        'general' => 'General Setting',
        'duplicate-order' => 'Duplicate Order Setting',
        'pixels' => 'Pixels Setting',
        'social' => 'Social Media',
        'contact' => 'Contact',
        'shipping' => 'Shipping & Payment',
        'order-status' => 'Order Status',
        'fraud-api' => 'Fraud Check API',
        'courier-api' => 'Courier API',
        'leadership' => 'Leadership Messages',
        'home-video' => 'Home Video',
        'mail' => 'Mail (SMTP)',
    ];

    private const SECTION_KEYS = [
        'general' => ['site_name', 'site_tagline'],
        'duplicate-order' => ['duplicate_block_enabled', 'duplicate_window_minutes', 'duplicate_block_message'],
        'pixels' => ['fb_pixel_id', 'gtm_id', 'ga_id', 'fb_capi_enabled', 'fb_capi_token', 'fb_capi_test_code'],
        'fraud-api' => ['bdcourier_api_key'],
        'courier-api' => [
            'steadfast_api_key', 'steadfast_secret_key',
            'pathao_base_url', 'pathao_client_id', 'pathao_client_secret', 'pathao_username',
            'pathao_password', 'pathao_store_id', 'pathao_city_id', 'pathao_zone_id',
            'pathao_delivery_type', 'pathao_item_weight',
            'carrybee_base_url', 'carrybee_api_key', 'carrybee_secret_key', 'carrybee_city', 'carrybee_item_weight',
        ],
        'social' => ['facebook', 'youtube', 'instagram', 'tiktok', 'whatsapp'],
        'contact' => ['hotline', 'support_hours', 'email', 'address'],
        'leadership' => [],
        'shipping' => [
            'delivery_inside', 'delivery_outside', 'free_shipping_min', 'topbar_shipping', 'free_shipping_note',
            'bank_payment_enabled', 'bank_payment_details', 'mobile_pay_number',
        ],
        'home-video' => ['promo_youtube', 'promo_video_title', 'promo_video_text', 'promo_video_points'],
    ];

    public function section(string $section = 'general')
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        return view('admin.settings.'.$section, ['section' => $section]);
    }

    public function update(Request $request, string $section)
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);

        if ($section === 'order-status') {
            $statuses = array_values(array_unique(array_filter(array_map(
                fn ($s) => strtolower(preg_replace('/[^a-z0-9 _-]/i', '', trim((string) $s))),
                (array) $request->input('statuses', [])
            ))));

            if (count($statuses) < 2) {
                return back()->with('error', 'At least two statuses required.');
            }

            Setting::set('order_statuses', json_encode($statuses));

            return back()->with('success', 'Order statuses saved. Existing orders keep their current status values.');
        }

        if ($section === 'leadership') {
            return $this->updateLeadership($request);
        }

        if ($section === 'mail') {
            return $this->updateMail($request);
        }

        if ($section === 'home-video') {
            $request->validate([
                'promo_youtube' => ['nullable', 'string', 'max:300', function ($attribute, $value, $fail) {
                    if (! youtube_video($value)) {
                        $fail('Paste a YouTube video link, for example https://www.youtube.com/watch?v=... or a youtu.be or Shorts link.');
                    }
                }],
                'promo_video_title' => 'nullable|string|max:120',
                'promo_video_text' => 'nullable|string|max:400',
                'promo_video_points' => 'nullable|string|max:400',
            ]);
        }

        foreach (self::SECTION_KEYS[$section] ?? [] as $key) {
            if ($request->has($key)) {
                Setting::set($key, (string) $request->input($key));
            }
        }

        if ($section === 'pixels') {
            // Additional Facebook Pixels beyond the original single fb_pixel_id above —
            // that field and fb_capi_token are left completely untouched.
            $ids = (array) $request->input('extra_pixel_id', []);
            $tokens = (array) $request->input('extra_pixel_token', []);
            $extra = [];
            foreach ($ids as $i => $id) {
                $id = trim((string) $id);
                if ($id === '') {
                    continue;
                }
                $extra[] = ['id' => $id, 'token' => trim((string) ($tokens[$i] ?? ''))];
            }
            Setting::set('fb_extra_pixels', json_encode($extra));
        }

        if ($section === 'general') {
            // Empty value = use the bundled brand file in public/images/brand.
            foreach (['logo', 'logo_light', 'favicon'] as $key) {
                if ($request->hasFile($key)) {
                    $request->validate([$key => 'image|max:2048']);
                    $file = $request->file($key);
                    $name = str_replace('_', '-', $key).'-'.time().'.'.$file->getClientOriginalExtension();
                    $file->move(public_path('uploads'), $name);
                    Setting::set($key, 'uploads/'.$name);
                } elseif ($request->boolean('remove_'.$key)) {
                    Setting::set($key, '');
                }
            }
        }

        return back()->with('success', 'Settings saved.');
    }
    /** SMTP account used for job application mails. The password is stored encrypted and never shown again. */
    private function updateMail(Request $request)
    {
        $data = $request->validate([
            'mail_host' => 'nullable|string|max:150',
            'mail_port' => 'nullable|integer|min:1|max:65535',
            'mail_encryption' => 'nullable|in:ssl,tls',
            'mail_username' => 'nullable|string|max:150',
            'mail_password' => 'nullable|string|max:200',
            'mail_from_address' => 'nullable|email|max:150',
            'mail_from_name' => 'nullable|string|max:100',
            'careers_email' => 'nullable|email|max:150',
        ]);

        foreach (['mail_host', 'mail_port', 'mail_encryption', 'mail_username', 'mail_from_address', 'mail_from_name', 'careers_email'] as $key) {
            Setting::set($key, trim((string) ($data[$key] ?? '')));
        }
        // Empty password field keeps the saved one.
        if (! empty($data['mail_password'])) {
            Setting::set('mail_password', Crypt::encryptString($data['mail_password']));
        }

        return back()->with('success', 'Mail settings saved.');
    }

    /** One-click "price off": hides every price and closes ordering, or brings both back. Prices stay as saved. */
    public function togglePrices()
    {
        $hide = ! prices_hidden();
        Setting::set('prices_hidden', $hide ? '1' : '0');

        return back()->with('success', $hide
            ? 'Prices are off. The website shows no prices and online ordering is closed.'
            : 'Prices are on again. The website shows prices and takes orders as before.');
    }

    /** Send a short test mail to the careers inbox with the saved settings. */
    public function testMail()
    {
        $inbox = MailSettings::careersInbox();
        if (! $inbox || ! MailSettings::apply()) {
            return back()->with('error', 'Save the SMTP settings and a careers email first.');
        }

        try {
            Mail::raw('This is a test from '.setting('site_name', 'SF Enterprise').'. Job applications with CVs will arrive at this address.', function ($m) use ($inbox) {
                $m->to($inbox)->subject('Test mail: job applications');
            });
        } catch (Throwable $e) {
            return back()->with('error', 'Test failed: '.$e->getMessage());
        }

        return back()->with('success', 'Test mail sent to '.$inbox.'. Check the inbox (and spam folder).');
    }

    /** Chairman, MD and GM messages: text fields plus an optional photo each. */
    private function updateLeadership(Request $request)
    {
        $rules = ['leaders_heading' => 'nullable|string|max:120'];
        foreach (Leadership::ROLES as $role) {
            $rules += [
                "leader_{$role}_name" => 'nullable|string|max:100',
                "leader_{$role}_title" => 'nullable|string|max:120',
                "leader_{$role}_quote" => 'nullable|string|max:300',
                "leader_{$role}_message" => 'nullable|string|max:5000',
                "leader_{$role}_photo" => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=300,min_height=300',
            ];
        }
        $data = $request->validate($rules);

        Setting::set('leaders_enabled', $request->boolean('leaders_enabled') ? '1' : '0');
        foreach (Leadership::textKeys() as $key) {
            if ($key !== 'leaders_enabled' && array_key_exists($key, $data)) {
                Setting::set($key, trim((string) $data[$key]));
            }
        }

        foreach (Leadership::ROLES as $role) {
            $key = "leader_{$role}_photo";
            if ($request->hasFile($key)) {
                $name = 'leader-'.$role.'-'.Str::random(12).'.'.$request->file($key)->guessExtension();
                $request->file($key)->move(public_path('uploads'), $name);
                Setting::set($key, 'uploads/'.$name);
            } elseif ($request->boolean('remove_'.$key)) {
                Setting::set($key, '');
            }
        }

        return back()->with('success', 'Leadership messages saved.');
    }
}
