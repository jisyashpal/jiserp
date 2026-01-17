<?php
namespace App\Http\Controllers;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller {
    public function index() {
        $clients = Client::where('is_active', true)->paginate(15);
        return view('clients.index', compact('clients'));
    }
    
    public function create() {
        return view('clients.create');
    }
    
    public function store(Request $request) {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'gst_number' => 'nullable|string',
            'address' => 'nullable|string',
        ]);
        $validated['is_active'] = true;
        Client::create($validated);
        return redirect()->route('clients.index')->with('success', 'Client created!');
    }
    
    public function edit(Client $client) {
        return view('clients.edit', compact('client'));
    }
    
    public function update(Request $request, Client $client) {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);
        $client->update($validated);
        return redirect()->route('clients.index')->with('success', 'Client updated!');
    }
    
    public function destroy(Client $client) {
        $client->delete();
        return redirect()->route('clients.index')->with('success', 'Client deleted!');
    }
}
