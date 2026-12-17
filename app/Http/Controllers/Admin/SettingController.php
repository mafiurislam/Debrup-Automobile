<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allAsMap();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:150'],
            'site_short_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:250'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'call_number' => ['nullable', 'string', 'max:30'],
            'counter_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:300'],
            'gst_number' => ['nullable', 'string', 'max:60'],
            'working_hours' => ['nullable', 'string', 'max:200'],
            'about_title' => ['nullable', 'string', 'max:200'],
            'about_subtitle' => ['nullable', 'string', 'max:300'],
            'about_content' => ['nullable', 'string', 'max:5000'],
            'about_years' => ['nullable', 'string', 'max:30'],
            'about_parts_count' => ['nullable', 'string', 'max:30'],
            'about_clients_count' => ['nullable', 'string', 'max:30'],
            'footer_about' => ['nullable', 'string', 'max:1000'],
            'footer_copyright' => ['nullable', 'string', 'max:200'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'twitter_url' => ['nullable', 'string', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'max:255'],
            'whatsapp_url' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:3072'],
            'about_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $textKeys = [
            'site_name', 'site_short_name', 'site_tagline',
            'email', 'phone', 'whatsapp_number', 'call_number', 'counter_number', 'address', 'gst_number', 'working_hours',
            'about_title', 'about_subtitle', 'about_content', 'about_years', 'about_parts_count', 'about_clients_count',
            'footer_about', 'footer_copyright',
        ];

        foreach ($textKeys as $key) {
            if (array_key_exists($key, $validated)) {
                Setting::setValue($key, $validated[$key] ?? '');
            }
        }

        $socialKeys = ['facebook_url', 'instagram_url', 'youtube_url', 'twitter_url', 'linkedin_url', 'whatsapp_url'];
        foreach ($socialKeys as $socialKey) {
            if (array_key_exists($socialKey, $validated)) {
                Setting::setValue($socialKey, Setting::normalizeUrl($validated[$socialKey]), 'social');
            }
        }

        if ($request->boolean('remove_logo')) {
            MediaStorage::deleteSafe(Setting::getValue('logo'));
            Setting::setValue('logo', '', 'general');
        } elseif ($request->hasFile('logo')) {
            MediaStorage::deleteSafe(Setting::getValue('logo'));
            $logoPath = MediaStorage::storeImage($request->file('logo'), 'branding');
            Setting::setValue('logo', $logoPath, 'general');
        }

        if ($request->hasFile('about_image')) {
            MediaStorage::deleteSafe(Setting::getValue('about_image'));
            $aboutPath = MediaStorage::storeImage($request->file('about_image'), 'branding');
            Setting::setValue('about_image', $aboutPath, 'about');
        }

        return back()->with('success', 'Website content and settings saved successfully!');
    }

    public function messages(): View
    {
        $messages = ContactMessage::latest()->paginate(15);

        return view('admin.messages.index', compact('messages'));
    }

    public function markMessageRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Enquiry marked as read.');
    }

    public function deleteMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Enquiry deleted.');
    }
}
