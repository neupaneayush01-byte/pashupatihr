<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Services\FileUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use InvalidArgumentException;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::query()->orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request, FileUploadService $files, ActivityLogger $logger): RedirectResponse
    {
        $settings = SiteSetting::query()->get();

        $rules = [];
        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                $rules["files.{$setting->key}"] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:15360'];
            } elseif ($setting->type === 'video') {
                $rules["files.{$setting->key}"] = ['nullable', 'file', 'mimes:mp4,webm,mov,m4v', 'max:51200'];
            } elseif ($setting->type === 'color') {
                $rules["settings.{$setting->key}"] = ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'];
            } elseif ($setting->type === 'select_media') {
                $rules["settings.{$setting->key}"] = ['nullable', 'in:image,video'];
            } elseif ($setting->type === 'url') {
                $rules["settings.{$setting->key}"] = ['nullable', 'url', 'max:1000'];
            } elseif ($setting->type === 'number') {
                $rules["settings.{$setting->key}"] = ['nullable', 'integer', 'min:0', 'max:10000000'];
            } else {
                $rules["settings.{$setting->key}"] = ['nullable', 'string', 'max:3000'];
            }
        }

        $validated = $request->validate($rules);

        $uploadedHeroImage = $request->hasFile('files.hero_bg_image');
        $uploadedHeroVideo = $request->hasFile('files.hero_bg_video');

        foreach ($settings as $setting) {
            try {
                if ($setting->type === 'image' && $request->hasFile("files.{$setting->key}")) {
                    $oldName = str_starts_with((string) $setting->value, '/storage/branding/')
                        ? basename($setting->value)
                        : null;
                    $filename = $files->storeImage($request->file("files.{$setting->key}"), 'branding', $oldName, 1600);
                    $setting->update(['value' => '/storage/branding/'.$filename]);
                } elseif ($setting->type === 'video' && $request->hasFile("files.{$setting->key}")) {
                    $oldName = str_starts_with((string) $setting->value, '/storage/branding/')
                        ? basename($setting->value)
                        : null;
                    $filename = $files->storeVideo($request->file("files.{$setting->key}"), 'branding', $oldName);
                    $setting->update(['value' => '/storage/branding/'.$filename]);
                } elseif (array_key_exists($setting->key, $validated['settings'] ?? [])) {
                    $setting->update(['value' => $validated['settings'][$setting->key]]);
                }
            } catch (InvalidArgumentException $e) {
                return back()->withErrors(["files.{$setting->key}" => $e->getMessage()]);
            } catch (\Throwable $e) {
                Log::error('Settings upload failed', ['key' => $setting->key, 'error' => $e->getMessage()]);

                return back()->withErrors(["files.{$setting->key}" => 'Could not save uploaded media file. Please ensure file size is within limits.']);
            }
        }

        // Automatically activate the newly uploaded hero media type unless both were uploaded together
        if ($uploadedHeroVideo && ! $uploadedHeroImage) {
            SiteSetting::query()->where('key', 'hero_media_type')->update(['value' => 'video']);
        } elseif ($uploadedHeroImage && ! $uploadedHeroVideo) {
            SiteSetting::query()->where('key', 'hero_media_type')->update(['value' => 'image']);
        }

        SiteSetting::clearCache();
        $logger->log('settings.updated', 'Updated website customizer settings.');

        return back()->with('success', 'Website settings and customizer updated successfully.');
    }
}
