<?php
namespace App\Http\Controllers;
use App\Models\{LeaveRequest, LeaveType};
use Illuminate\Http\Request;

class LeaveRequestController extends Controller {
    public function index() {
        $leaves = LeaveRequest::with(['user', 'leaveType'])->where('user_id', auth()->id())->paginate(15);
        return view('leaves.index', compact('leaves'));
    }
    
    public function create() {
        $leaveTypes = LeaveType::where('is_active', true)->get();
        return view('leaves.create', compact('leaveTypes'));
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);
        
        $validated['user_id'] = auth()->id();
        $validated['total_days'] = now()->parse($validated['start_date'])->diffInDays($validated['end_date']) + 1;
        $validated['status'] = 'pending';
        
        LeaveRequest::create($validated);
        return redirect()->route('leaves.index')->with('success', 'Leave request submitted!');
    }
}
