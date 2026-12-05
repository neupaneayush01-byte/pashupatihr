<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->trim()->toString();

        $messages = ContactMessage::query()
            ->when($status && in_array($status, ContactMessage::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search): void {
                $q->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contacts.index', compact('messages', 'status', 'search'));
    }

    public function updateStatus(Request $request, ContactMessage $contact, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(ContactMessage::STATUSES)],
        ]);

        $contact->update(['status' => $validated['status']]);
        $logger->log('contact.status_updated', "Enquiry #{$contact->id} marked as {$validated['status']}.", $contact);

        return back()->with('success', 'Enquiry status updated.');
    }

    public function destroy(ContactMessage $contact, ActivityLogger $logger): RedirectResponse
    {
        $sender = $contact->name;
        $contact->delete();
        $logger->log('contact.deleted', "Deleted enquiry from {$sender}");

        return back()->with('success', 'Enquiry deleted.');
    }
}
