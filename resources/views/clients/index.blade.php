@extends('layouts.admin')
@section('title', 'Clients')
@section('page_title', 'Client Management')
@section('content')
    <div class="card stat-card">
        <div class="card-header bg-white d-flex justify-content-between">
            <h5 class="mb-0">All Clients</h5>
            <a href="{{ route('clients.create') }}" class="btn btn-success"><i class="bi bi-plus"></i> Add Client</a>
        </div>
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Company</th>
                        <th>Contact Person</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>{{ $client->company_name }}</td>
                            <td>{{ $client->contact_person ?? '-' }}</td>
                            <td>{{ $client->email ?? '-' }}</td>
                            <td>{{ $client->phone ?? '-' }}</td>
                            <td>
                                <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('clients.destroy', $client) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i
                                            class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No clients found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $clients->links() }}
        </div>
    </div>
@endsection
