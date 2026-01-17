<?php
namespace App\Http\Controllers;
use Spatie\Permission\Models\{Role, Permission};
use Illuminate\Http\Request;

class RoleController extends Controller {
    public function index() {
        $roles = Role::with('permissions')->paginate(15);
        return view('roles.index', compact('roles'));
    }
    
    public function create() {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }
    
    public function store(Request $request) {
        $validated = $request->validate(['name' => 'required|string|unique:roles']);
        $role = Role::create($validated);
        
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        return redirect()->route('roles.index')->with('success', 'Role created!');
    }
    
    public function edit(Role $role) {
        $permissions = Permission::all();
        return view('roles.edit', compact('role', 'permissions'));
    }
    
    public function update(Request $request, Role $role) {
        $validated = $request->validate(['name' => 'required|string|unique:roles,name,' . $role->id]);
        $role->update($validated);
        
        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }
        
        return redirect()->route('roles.index')->with('success', 'Role updated!');
    }
    
    public function destroy(Role $role) {
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted!');
    }
}
