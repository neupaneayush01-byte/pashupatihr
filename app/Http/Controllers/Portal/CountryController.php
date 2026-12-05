<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        $countries = Country::query()->orderBy('sort_order')->paginate(15);

        return view('admin.countries.index', compact('countries'));
    }

    public function create(): View
    {
        return view('admin.countries.form', ['country' => new Country(['is_published' => true])]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('countries', 'slug')],
            'iso_code' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:2000'],
            'key_sectors' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : $this->uniqueSlug($data['name']);
        $data['iso_code'] = strtolower(trim($data['iso_code']));
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $country = Country::query()->create($data);
        $logger->log('country.created', "Added destination country: {$country->name}", $country);

        return redirect()->route('admin.countries.index')->with('success', 'Country added successfully.');
    }

    public function edit(Country $country): View
    {
        return view('admin.countries.form', compact('country'));
    }

    public function update(Request $request, Country $country, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', 'alpha_dash', Rule::unique('countries', 'slug')->ignore($country->id)],
            'iso_code' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string', 'max:2000'],
            'key_sectors' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : $this->uniqueSlug($data['name'], $country->id);
        $data['iso_code'] = strtolower(trim($data['iso_code']));
        $data['is_published'] = $request->boolean('is_published');

        $country->update($data);
        $logger->log('country.updated', "Updated destination country: {$country->name}", $country);

        return redirect()->route('admin.countries.index')->with('success', 'Country updated successfully.');
    }

    public function destroy(Country $country, ActivityLogger $logger): RedirectResponse
    {
        $name = $country->name;
        $country->delete();
        $logger->log('country.deleted', "Deleted destination country: {$name}");

        return redirect()->route('admin.countries.index')->with('success', 'Country deleted.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'country';
        $slug = $base;
        $suffix = 2;

        while (Country::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
