@extends('admin.layout')

@section('title', 'Borrows Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Borrows Management</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="digital" {{ request('type') == 'digital' ? 'selected' : '' }}>Digital</option>
                        <option value="physical" {{ request('type') == 'physical' ? 'selected' : '' }}>Physical</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-secondary">Filter</button>
                </div>
            </div>
        </form>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Book</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Borrow Date</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($borrows as $borrow)
                <tr>
                    <td>{{ $borrow->id }}</td>
                    <td>{{ $borrow->user->name }}</td>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ ucfirst($borrow->type) }}</td>
                    <td>
                        <span class="badge bg-{{ $borrow->status === 'active' ? 'success' : ($borrow->status === 'pending' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($borrow->status) }}
                        </span>
                    </td>
                    <td>{{ $borrow->borrow_date ? $borrow->borrow_date->format('Y-m-d') : '-' }}</td>
                    <td>{{ $borrow->due_date ? $borrow->due_date->format('Y-m-d') : '-' }}</td>
                    <td>
                        @if($borrow->status === 'pending' && $borrow->type === 'physical')
                            <form action="{{ route('admin.borrows.approve', $borrow->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                            </form>
                        @endif
                        @if($borrow->status === 'active')
                            <form action="{{ route('admin.borrows.return', $borrow->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-primary">Return</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $borrows->links() }}
    </div>
</div>
@endsection


