@extends('layouts.bootstrap')
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Services</h5>
        <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">Add New</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Name</th><th>Type</th><th>Price</th></tr></thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->type }}</td>
                    <td>Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $services->links() }}
    </div>
</div>
@endsection
