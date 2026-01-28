@extends('layouts.bootstrap')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Customers</h5>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">Add New</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th></tr></thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $customers->links() }}
    </div>
</div>
@endsection
