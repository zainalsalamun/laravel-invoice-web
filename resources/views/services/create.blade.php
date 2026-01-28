@extends('layouts.bootstrap')
@section('content')
<div class="card">
    <div class="card-header">Add Service</div>
    <div class="card-body">
        <form action="{{ route('services.store') }}" method="POST">
            @csrf
            <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3">
                <label>Type</label>
                <select name="type" class="form-select" required>
                    <option value="Local Loop">Local Loop</option>
                    <option value="Collocation">Collocation</option>
                    <option value="Crossconnect">Crossconnect</option>
                    <option value="Interconnection">Interconnection</option>
                </select>
            </div>
            <div class="mb-3"><label>Bandwidth</label><input type="text" name="bandwidth" class="form-control"></div>
            <div class="mb-3"><label>Price</label><input type="number" name="price" class="form-control" required></div>
            <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
            <button class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection
