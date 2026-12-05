<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Sector;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SectorController extends Controller
{
    public function index(): View
    {
        $sectors = Sector::query()->orderBy('sort_order')->paginate(15);

        return view('admin.sectors.index', compact('sectors'));
    }

    public function create(): View
    {
        return view('admin.sectors.form', ['sector' => new Sector(['is_published' => true])]);
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'alpha_dash', Rule::unique('sectors', 'slug')],
            'icon' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
            'roles_list' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : $this->uniqueSlug($data['name']);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $sector = Sector::query()->create($data);
        $logger->log('sector.created', "Added sector: {$sector->name}", $sector);

        return redirect()->route('admin.sectors.index')->with('success', 'Sector added successfully.');
    }

    public function edit(Sector $sector): View
    {
        return view('admin.sectors.form', compact('sector'));
    }

    public function update(Request $request, Sector $sector, ActivityLogger $logger): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', 'alpha_dash', Rule::unique('sectors', 'slug')->ignore($sector->id)],
            'icon' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
            'roles_list' => ['nullable', 'string', 'max:2000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['slug'] = ! empty($data['slug']) ? $data['slug'] : $this->uniqueSlug($data['name'], $sector->id);
        $data['is_published'] = $request->boolean('is_published');

        $sector->update($data);
        $logger->log('sector.updated', "Updated sector: {$sector->name}", $sector);

        return redirect()->route('admin.sectors.index')->with('success', 'Sector updated successfully.');
    }

    public function destroy(Sector $sector, ActivityLogger $logger): RedirectResponse
    {
        $name = $sector->name;
        $sector->delete();
        $logger->log('sector.deleted', "Deleted sector: {$name}");

        return redirect()->route('admin.sectors.index')->with('success', 'Sector deleted.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'sector';
        $slug = $base;
        $suffix = 2;

        while (Sector::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
