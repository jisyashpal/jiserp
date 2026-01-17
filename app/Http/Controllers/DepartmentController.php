<?php
namespace App\Http\Controllers;
use App\Models\{Department, Branch};
use Illuminate\Http\Request;

class DepartmentController extends Controller {
    public function index() {
        $departments = Department::with('branch')->paginate(15);
        return view('departments.index', compact('departments'));
    }
    
    public function create() {
        $branches = Branch::where('is_active', true)->get();
        return view('departments.create', compact('branches'));
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
        ]);
        $validated['is_active'] = true;
        Department::create($validated);
        return redirect()->route('departments.index')->with('success', 'Department created!');
    }
    
    public function edit(Department $department) {
        $branches = Branch::where('is_active', true)->get();
        return view('departments.edit', compact('department', 'branches'));
    }
    
    public function update(Request $request, Department $department) {
        $validated = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'name' => 'required|string|max:255',
        ]);
        $department->update($validated);
        return redirect()->route('departments.index')->with('success', 'Department updated!');
    }
    
    public function destroy(Department $department) {
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Department deleted!');
    }
}
