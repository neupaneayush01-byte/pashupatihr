<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeRentDue;
use App\Models\StaffPayrollDue;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $staffList = User::query()
            ->where('is_owner', false)
            ->whereIn('role', ['staff', 'admin'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        $selectedStaffId = $request->integer('staff_id');
        $selectedStaff = $selectedStaffId ? $staffList->firstWhere('id', $selectedStaffId) : $staffList->first();

        // Live database sums across all staff payroll entries (zero dummy values)
        $companyTotals = StaffPayrollDue::query()
            ->selectRaw('COALESCE(SUM(due_amount), 0) as total_billed')
            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'paid' THEN due_amount ELSE paid_amount END), 0) as total_paid")
            ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('pending', 'partial') THEN MAX(0, due_amount - paid_amount) ELSE 0 END), 0) as total_pending")
            ->first();

        $totalPending = 0.0;
        $totalPaid = 0.0;
        $pendingSalaries = collect();
        $paidSalaries = collect();

        if ($selectedStaff) {
            $staffAgg = StaffPayrollDue::query()
                ->where('staff_id', $selectedStaff->id)
                ->selectRaw("COALESCE(SUM(CASE WHEN status = 'paid' THEN due_amount ELSE paid_amount END), 0) as paid_sum")
                ->selectRaw("COALESCE(SUM(CASE WHEN status IN ('pending', 'partial') THEN MAX(0, due_amount - paid_amount) ELSE 0 END), 0) as pending_sum")
                ->first();

            $totalPending = (float) ($staffAgg->pending_sum ?? 0);
            $totalPaid = (float) ($staffAgg->paid_sum ?? 0);

            $pendingSalaries = StaffPayrollDue::query()
                ->where('staff_id', $selectedStaff->id)
                ->whereIn('status', ['pending', 'partial'])
                ->orderByDesc('salary_year')
                ->orderByDesc('salary_month')
                ->get();

            $paidSalaries = StaffPayrollDue::query()
                ->where('staff_id', $selectedStaff->id)
                ->whereIn('status', ['paid', 'partial'])
                ->orderByDesc('paid_at')
                ->orderByDesc('salary_year')
                ->orderByDesc('salary_month')
                ->get();
        }

        $nepaliMonths = OfficeRentDue::NEPALI_MONTHS;

        return view('admin.payroll.index', compact(
            'staffList',
            'selectedStaff',
            'companyTotals',
            'totalPending',
            'totalPaid',
            'pendingSalaries',
            'paidSalaries',
            'nepaliMonths'
        ));
    }

    public function store(Request $request, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'staff_id' => ['required', 'exists:users,id'],
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'between:2020,2100'],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
        ]);

        $exists = StaffPayrollDue::query()
            ->where('staff_id', $validated['staff_id'])
            ->where('salary_month', $validated['month'])
            ->where('salary_year', $validated['year'])
            ->whereIn('status', ['pending', 'partial'])
            ->exists();

        if ($exists) {
            return back()->withErrors(['month' => 'An unpaid or partially paid salary already exists for the selected month. Edit or pay the existing entry below.']);
        }

        $payroll = StaffPayrollDue::query()->create([
            'staff_id' => $validated['staff_id'],
            'salary_month' => $validated['month'],
            'salary_year' => $validated['year'],
            'due_amount' => $validated['amount'],
            'paid_amount' => 0,
            'status' => 'pending',
        ]);

        $logger->log('payroll.created', "Added salary due for staff #{$payroll->staff_id} ({$payroll->monthName()} {$payroll->salary_year})", $payroll);

        return redirect()->route('admin.payroll.index', ['staff_id' => $payroll->staff_id])
            ->with('success', 'Monthly salary due added.');
    }

    public function update(Request $request, StaffPayrollDue $payroll, ActivityLogger $logger): RedirectResponse
    {
        $validated = $request->validate([
            'salary_month' => ['required', 'integer', 'between:1,12'],
            'salary_year' => ['required', 'integer', 'between:2020,2100'],
            'due_amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
        ]);

        $newDue = (float) $validated['due_amount'];
        $paid = (float) ($payroll->paid_amount ?? 0);
        $status = $paid >= $newDue ? 'paid' : ($paid > 0 ? 'partial' : 'pending');

        $payroll->update([
            'salary_month' => $validated['salary_month'],
            'salary_year' => $validated['salary_year'],
            'due_amount' => $newDue,
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($payroll->paid_at ?? now()) : null,
        ]);

        $logger->log('payroll.updated', "Edited salary entry #{$payroll->id} ({$payroll->monthName()} {$payroll->salary_year}) to NPR {$newDue}", $payroll);

        return redirect()->route('admin.payroll.index', ['staff_id' => $payroll->staff_id])
            ->with('success', 'Salary entry updated.');
    }

    public function markPaid(Request $request, StaffPayrollDue $payroll, ActivityLogger $logger): RedirectResponse
    {
        $remaining = $payroll->remainingAmount();
        $mode = $request->string('pay_mode')->toString();

        if ($mode === 'half') {
            $payment = round($remaining / 2, 2);
        } else {
            $validated = $request->validate([
                'amount' => ['required', 'numeric', 'min:1', 'max:9999999'],
            ]);
            $payment = (float) $validated['amount'];
        }

        $dueTotal = (float) $payroll->due_amount;
        $newPaid = min($dueTotal, round((float) ($payroll->paid_amount ?? 0) + $payment, 2));
        $isFullyPaid = $newPaid >= $dueTotal;

        $payroll->update([
            'paid_amount' => $newPaid,
            'status' => $isFullyPaid ? 'paid' : 'partial',
            'paid_at' => now(),
        ]);

        $actionLabel = $isFullyPaid ? 'paid in full' : "partially paid (NPR {$payment})";
        $logger->log('payroll.paid', "Salary {$actionLabel} for staff #{$payroll->staff_id} ({$payroll->monthName()} {$payroll->salary_year})", $payroll);

        return redirect()->route('admin.payroll.index', ['staff_id' => $payroll->staff_id])
            ->with('success', $isFullyPaid ? 'Salary marked as paid in full.' : 'Partial salary payment recorded.');
    }

    public function destroy(StaffPayrollDue $payroll, ActivityLogger $logger): RedirectResponse
    {
        $staffId = $payroll->staff_id;
        $label = "{$payroll->monthName()} {$payroll->salary_year}";
        $payroll->delete();

        $logger->log('payroll.deleted', "Deleted salary entry ({$label}) for staff #{$staffId}.");

        return redirect()->route('admin.payroll.index', ['staff_id' => $staffId])
            ->with('success', 'Salary record permanently deleted from database.');
    }
}
