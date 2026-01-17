<?php
namespace App\Http\Controllers;
use App\Models\ExpenseClaim;
use Illuminate\Http\Request;

class ExpenseClaimController extends Controller {
    public function index() {
        $expenses = ExpenseClaim::with('user')->where('user_id', auth()->id())->paginate(15);
        return view('expenses.index', compact('expenses'));
    }
    
    public function create() {
        return view('expenses.create');
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'description' => 'nullable|string',
        ]);
        
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';
        ExpenseClaim::create($validated);
        return redirect()->route('expenses.index')->with('success', 'Expense claim submitted!');
    }
}
