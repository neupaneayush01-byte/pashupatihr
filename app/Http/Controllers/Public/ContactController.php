<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(SeoService $seo): View
    {
        return view('public.contact', [
            'schemas' => [
                $seo->breadcrumbSchema([
                    ['name' => 'Home', 'url' => route('home')],
                    ['name' => 'Contact Us', 'url' => route('contact')],
                ]),
            ],
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        $data = $request->validated();

        ContactMessage::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you! Your message has been received. Our team will contact you soon.');
    }
}
