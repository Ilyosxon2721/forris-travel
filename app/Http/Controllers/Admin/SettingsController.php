<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    // Grouped settings with defaults
    private const GROUPS = [
        'general' => [
            'site_name'        => ['type' => 'text',  'label' => 'Название сайта'],
            'site_description' => ['type' => 'textarea', 'label' => 'Описание сайта (meta)'],
            'site_keywords'    => ['type' => 'text',  'label' => 'Ключевые слова (meta)'],
            'site_email'       => ['type' => 'text',  'label' => 'Email сайта'],
            'site_phone'       => ['type' => 'text',  'label' => 'Телефон'],
            'site_address'     => ['type' => 'text',  'label' => 'Адрес'],
            'site_working_hours' => ['type' => 'text', 'label' => 'Режим работы'],
        ],
        'social' => [
            'telegram_url'   => ['type' => 'text', 'label' => 'Telegram'],
            'instagram_url'  => ['type' => 'text', 'label' => 'Instagram'],
            'facebook_url'   => ['type' => 'text', 'label' => 'Facebook'],
            'youtube_url'    => ['type' => 'text', 'label' => 'YouTube'],
            'telegram_bot'   => ['type' => 'text', 'label' => 'Telegram Bot (username)'],
        ],
        'payments' => [
            'click_merchant_id'  => ['type' => 'text', 'label' => 'Click Merchant ID'],
            'click_service_id'   => ['type' => 'text', 'label' => 'Click Service ID'],
            'payme_merchant_id'  => ['type' => 'text', 'label' => 'Payme Merchant ID'],
            'payme_test_mode'    => ['type' => 'boolean', 'label' => 'Payme тестовый режим'],
        ],
        'notifications' => [
            'sms_enabled'     => ['type' => 'boolean', 'label' => 'SMS уведомления'],
            'eskiz_email'     => ['type' => 'text',    'label' => 'Eskiz Email'],
            'telegram_notify_chat' => ['type' => 'text', 'label' => 'Telegram чат для уведомлений менеджерам'],
        ],
    ];

    public function index(): View
    {
        $existing = Setting::all()->keyBy('key');

        $settings = [];
        foreach (self::GROUPS as $group => $keys) {
            foreach ($keys as $key => $meta) {
                $settings[$group][$key] = array_merge($meta, [
                    'value' => $existing->get($key)?->value ?? '',
                ]);
            }
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->input('settings', []);

        foreach (self::GROUPS as $group => $keys) {
            foreach ($keys as $key => $meta) {
                $value = $meta['type'] === 'boolean'
                    ? ($request->has("settings.{$key}") ? '1' : '0')
                    : ($inputs[$key] ?? '');

                Setting::set($key, $value, $meta['type'], $group);
            }
        }

        return back()->with('success', 'Настройки сохранены.');
    }
}
