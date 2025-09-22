<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AccountsPayable;
use App\Models\InventoryPurchase;
use App\Models\Payment;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class AccountsPayableController extends Controller
{
    /**
     * Display accounts payable dashboard
     */
    public function index(Request $request)
    {
        $query = AccountsPayable::with(['supplier', 'inventoryPurchase']);

        // Filter by supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date);
        }

        // Search by description
        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }

        $payables = $query->orderBy('created_at', 'desc')->paginate(15);
        $suppliers = Supplier::orderBy('name')->get();

        // Summary statistics
        $totalPayables = AccountsPayable::sum('outstanding_amount');
        $totalAmount = AccountsPayable::sum('amount');
        $totalPaid = AccountsPayable::sum('paid_amount');

        return view('accounts-payable.index', compact(
            'payables',
            'suppliers',
            'totalPayables',
            'totalAmount',
            'totalPaid'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('accounts-payable.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'nullable|date|after:today',
            'description' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['outstanding_amount'] = $data['amount'];
        $data['status'] = 'pending';

        AccountsPayable::create($data);

        return redirect()->route('accounts-payable.index')
            ->with('success', 'Accounts payable record created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(AccountsPayable $accountsPayable)
    {
        $accountsPayable->load(['supplier', 'inventoryPurchase', 'payments']);
        return view('accounts-payable.show', compact('accountsPayable'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccountsPayable $accountsPayable)
    {
        $suppliers = Supplier::orderBy('name')->get();
        return view('accounts-payable.edit', compact('accountsPayable', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccountsPayable $accountsPayable)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'amount' => 'required|numeric|min:0.01',
            'due_date' => 'nullable|date|after:today',
            'description' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();

        // Recalculate outstanding amount
        $data['outstanding_amount'] = $data['amount'] - $accountsPayable->paid_amount;

        // Update payment status based on outstanding amount
        if ($data['outstanding_amount'] <= 0) {
            $data['status'] = 'paid';
        } elseif ($accountsPayable->paid_amount > 0) {
            $data['status'] = 'partial';
        } else {
            $data['status'] = 'pending';
        }

        $accountsPayable->update($data);

        return redirect()->route('accounts-payable.index')
            ->with('success', 'Accounts payable record updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccountsPayable $accountsPayable)
    {
        // Check if there are payments
        if ($accountsPayable->payments()->count() > 0) {
            return redirect()->route('accounts-payable.index')
                ->with('error', 'Cannot delete record with existing payments.');
        }

        $accountsPayable->delete();

        return redirect()->route('accounts-payable.index')
            ->with('success', 'Accounts payable record deleted successfully!');
    }

    /**
     * Record payment for payable
     */
    public function recordPayment(Request $request, AccountsPayable $accountsPayable)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:cash,bank_transfer,check,mobile_money',
            'payment_date' => 'required|date',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Check if payment amount doesn't exceed outstanding amount
        if ($request->amount > $accountsPayable->outstanding_amount) {
            return back()->withErrors(['amount' => 'Payment amount cannot exceed outstanding amount.']);
        }

        DB::transaction(function () use ($request, $accountsPayable) {
            // Create payment record
            Payment::create([
                'payable_type' => AccountsPayable::class,
                'payable_id' => $accountsPayable->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'reference_number' => $request->reference_number,
                'notes' => $request->notes,
            ]);

            // Update payable amounts
            $accountsPayable->paid_amount += $request->amount;
            $accountsPayable->outstanding_amount -= $request->amount;

            // Update payment status
            if ($accountsPayable->outstanding_amount <= 0) {
                $accountsPayable->status = 'paid';
            } elseif ($accountsPayable->paid_amount > 0) {
                $accountsPayable->status = 'partial';
            }

            $accountsPayable->save();
        });

        return redirect()->route('accounts-payable.show', $accountsPayable)
            ->with('success', 'Payment recorded successfully!');
    }
}
