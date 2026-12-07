<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function editWhatsApp(): View
    {
        $config = SiteSetting::whatsappConfig();

        return view('admin.settings.whatsapp', compact('config'));
    }

    public function updateWhatsApp(Request $request): RedirectResponse
    {
        $enabled = $request->boolean('whatsapp_enabled');

        $validated = $request->validate([
            'whatsapp_enabled' => ['nullable', 'boolean'],
            'whatsapp_phone' => [$enabled ? 'required' : 'nullable', 'string', 'max:40'],
            'whatsapp_message' => ['nullable', 'string', 'max:500'],
            'whatsapp_label' => ['nullable', 'string', 'max:60'],
        ], [
            'whatsapp_phone.required' => 'Please enter a WhatsApp phone number (including country code) when the button is enabled.',
        ]);

        if ($enabled && preg_replace('/[^0-9]/', '', (string) ($validated['whatsapp_phone'] ?? '')) === '') {
            return back()->withErrors([
                'whatsapp_phone' => 'Please enter a valid WhatsApp phone number with digits.',
            ])->withInput();
        }

        SiteSetting::setValue('whatsapp_enabled', $enabled ? '1' : '0');
        SiteSetting::setValue('whatsapp_phone', trim((string) ($validated['whatsapp_phone'] ?? '')));
        SiteSetting::setValue('whatsapp_message', trim((string) ($validated['whatsapp_message'] ?? '')));
        SiteSetting::setValue('whatsapp_label', trim((string) ($validated['whatsapp_label'] ?? 'Chat on WhatsApp')) ?: 'Chat on WhatsApp');

        return redirect()->route('admin.settings.whatsapp')
            ->with('success', 'Floating WhatsApp button settings saved successfully.');
    }

    public function editSeo(): View
    {
        $pages = [];
        foreach (config('seo.pages', []) as $key => $defaults) {
            $pages[$key] = [
                'label' => $defaults['label'] ?? ucfirst(str_replace('_', ' ', $key)),
                'title' => SiteSetting::getValue("seo_{$key}_title", $defaults['title'] ?? ''),
                'description' => SiteSetting::getValue("seo_{$key}_description", $defaults['description'] ?? ''),
                'default_title' => $defaults['title'] ?? '',
                'default_description' => $defaults['description'] ?? '',
            ];
        }

        return view('admin.settings.seo', compact('pages'));
    }

    public function updateSeo(Request $request): RedirectResponse
    {
        $pageKeys = array_keys(config('seo.pages', []));
        $rules = [];
        foreach ($pageKeys as $key) {
            $rules["seo.{$key}.title"] = ['nullable', 'string', 'max:120'];
            $rules["seo.{$key}.description"] = ['nullable', 'string', 'max:250'];
        }

        $validated = $request->validate($rules);

        foreach ($pageKeys as $key) {
            $title = trim((string) ($validated['seo'][$key]['title'] ?? ''));
            $desc = trim((string) ($validated['seo'][$key]['description'] ?? ''));
            SiteSetting::setValue("seo_{$key}_title", $title !== '' ? $title : null);
            SiteSetting::setValue("seo_{$key}_description", $desc !== '' ? $desc : null);
        }

        return redirect()->route('admin.settings.seo')
            ->with('success', 'Static page SEO titles and meta descriptions saved successfully.');
    }
}
