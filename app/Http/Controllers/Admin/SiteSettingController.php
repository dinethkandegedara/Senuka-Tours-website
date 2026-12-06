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
}
