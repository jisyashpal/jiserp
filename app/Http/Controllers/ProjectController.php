<?php
namespace App\Http\Controllers;
use App\Models\{Project, Client, User};
use Illuminate\Http\Request;

class ProjectController extends Controller {
    public function index() {
        // If employee, show only assigned projects
        if (auth()->user()->hasRole('Employee')) {
            $projects = auth()->user()->projects()->with('client')->paginate(15);
        } else {
            $projects = Project::with('client')->paginate(15);
        }
        return view('projects.index', compact('projects'));
    }
    
    public function create() {
        $clients = Client::where('is_active', true)->get();
        $users = User::where('is_active', true)->get();
        return view('projects.create', compact('clients', 'users'));
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'deadline' => 'nullable|date',
            'budget' => 'nullable|numeric',
            'status' => 'required|in:planned,in_progress,completed,on_hold',
        ]);
        $project = Project::create($validated);
        
        if ($request->has('team_members')) {
            $project->users()->attach($request->team_members);
        }
        
        return redirect()->route('projects.index')->with('success', 'Project created!');
    }
    
    public function edit(Project $project) {
        $clients = Client::where('is_active', true)->get();
        $users = User::where('is_active', true)->get();
        return view('projects.edit', compact('project', 'clients', 'users'));
    }
    
    public function update(Request $request, Project $project) {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'title' => 'required|string|max:255',
            'status' => 'required|in:planned,in_progress,completed,on_hold',
        ]);
        $project->update($validated);
        return redirect()->route('projects.index')->with('success', 'Project updated!');
    }
    
    public function destroy(Project $project) {
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Project deleted!');
    }
}
