<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeRentDue;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RentController extends Controller
{
    public function index(): View
    {
        $totals = OfficeRentDue::query()
            ->selectRaw('COALESCE(SUM(due_amount), 0) as total_billed')
            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'paid' THEN due_amount ELSE paid_amount END), 0) as total_paid")
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('pending', 'partial') THEN MAX(0, due_amount - paid_amount) ELSE 0 END), 0) as total_pending")
            ->first();

        $totalPending = (float) ($totals->total_pending ?? 0);
        $totalPaid = (float) ($totals->total_paid ?? 0);
        $totalBilled = (float) ($totals->total_billed ?? 0);

        $pendingRents = OfficeRentDue::query()
            ->whereIn('status', ['pending', 'partial'])
            ->orderByDesc('rent_year')
            ->orderByDesc('rent_month')
            ->get();

        $paidRents = OfficeRentDue::query()
            ->whereIn('status', ['paid', 'partial'])
            ->orderByDesc('paid_at')
            ->orderByDesc('rent_year')
            ->orderByDesc('rent_month')
            ->get();

        $nepaliMonths = OfficeRentDue::NEPALI_MONTHS;

        return view('admin.rent.index', compact('totalPending', 'totalPaid', 'totalBilled', 'pendingRents', 'paidRents', 'nepaliMonths'));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
        ]);

        $exists = OfficeRentDue::query()
            ->where('rent_month', $validated['month'])
            ->where('rent_year', $validated['year'])
            ->whereIn('status', ['pending', 'partial'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['month' => 'An unpaid or partially paid rent record already exists for that month and year.']);
        }

        $rent = OfficeRentDue::query()->create([
            'rent_month' => $validated['month'],
            'rent_year' => $validated['year'],
            'due_amount' => $validated['amount'],
            'paid_amount' => 0,
            'status' => 'pending',
        ]);

        $logger->log('rent.created', "Added rent due for {$rent->monthName()} {$rent->rent_year}", $rent);

        return back()->with('success', 'Monthly rent due added.');
    }

    public function update(Request $request, OfficeRentDue $rent, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'rent_month' => ['required', 'integer', 'between:1,12'],
            'rent_year' => ['required', 'integer', 'between:2020,2100'],
            'due_amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
        ]);

        $newDue = (float) $validated['due_amount'];
        $paid = (float) ($rent->paid_amount ?? 0);
        $status = $paid >= $newDue ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

        $conflict = OfficeRentDue::query()
            ->where('rent_month', $validated['rent_month'])
            ->where('rent_year', $validated['rent_year'])
            ->where('status', $status)
            ->where('id', '!=', $rent->id)
            ->exists();

        if ($conflict) {
            return back()->withErrors(['due_amount' => 'Another rent record with the same month, year, and status already exists.']);
        }

        $rent->update([
            'rent_month' => $validated['rent_month'],
            'rent_year' => $validated['rent_year'],
            'due_amount' => $newDue,
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($rent->paid_at ?? now()) : null,
        ]);

        $logger->log('rent.updated', "Updated rent record #{$rent->id} ({$rent->monthName()} {$rent->rent_year}) to NPR {$newDue}", $rent);

        return back()->with('success', 'Office rent entry updated.');
    }

    public function markPaid(Request $request, OfficeRentDue $rent, ActivityLogger $logger): RedirectResponse
    {
        $remaining = $rent->remainingAmount();
        $mode = $request->string('pay_mode')->toString();

        if ($mode === 'half') {
            $payment = round($remaining / 2, 2);
        } else {
            $validated = $request->validate([
                'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
            ]);
            $payment = (float) $validated['amount'];
        }

        $dueTotal = (float) $rent->due_amount;
        $newPaid = min($dueTotal, round((float) ($rent->paid_amount ?? 0) + $payment, 2));
        $isFullyPaid = $newPaid >= $dueTotal;

        if ($isFullyPaid) {
            $existingPaid = OfficeRentDue::query()
                ->where('rent_month', $rent->rent_month)
                ->where('rent_year', $rent->rent_year)
                ->where('status', 'paid')
                ->where('id', '!=', $rent->id)
                ->first();

            if ($existingPaid) {
                $existingPaid->update([
                    'due_amount' => (float) $existingPaid->due_amount + $dueTotal,
                    'paid_amount' => (float) $existingPaid->paid_amount + $dueTotal,
                    'paid_at' => now(),
                ]);
                $rent->delete();
                $logger->log('rent.paid', "Merged and completed rent payment for {$existingPaid->monthName()} {$existingPaid->rent_year}", $existingPaid);

                return back()->with('success', 'Rent marked as paid in full.');
            }
        }

        $rent->update([
            'paid_amount' => $newPaid,
            'status' => $isFullyPaid ? 'paid' : 'partial',
            'paid_at' => now(),
        ]);

        $logger->log('rent.paid', ($isFullyPaid ? 'Paid rent in full' : "Recorded partial rent payment (NPR {$payment})")." for {$rent->monthName()} {$rent->rent_year}", $rent);

        return back()->with('success', $isFullyPaid ? 'Rent marked as paid in full.' : 'Partial rent payment recorded.');
    }

    public function destroy(OfficeRentDue $rent, ActivityLogger $logger): RedirectResponse
    {
        $label = "{$rent->monthName()} {$rent->rent_year}";
        $rent->delete();

        $logger->log('rent.deleted', "Deleted office rent record ({$label}).");

        return back()->with('success', 'Office rent record permanently deleted from database.');
    }
}
