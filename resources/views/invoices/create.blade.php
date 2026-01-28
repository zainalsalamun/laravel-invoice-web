@extends('layouts.bootstrap')

@section('content')
<h4 class="mb-3">Create New Invoice</h4>
<form action="{{ route('invoices.store') }}" method="POST">
    @csrf
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Customer</label>
            <select name="customer_id" class="form-select" required>
                <option value="">Select Customer</option>
                @foreach($customers as $customer)
                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Invoice Date</label>
            <input type="date" name="invoice_date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" value="{{ date('Y-m-d', strtotime('+30 days')) }}" required>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Items</span>
            <button type="button" class="btn btn-success btn-sm" onclick="addRow()">Add Item</button>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0" id="itemsTable">
                <thead>
                    <tr>
                        <th width="40%">Description</th>
                        <th width="20%">Price</th>
                        <th width="10%">Qty</th>
                        <th width="20%">Subtotal</th>
                        <th width="10%"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <input type="text" name="items[0][description]" class="form-control" required placeholder="Service or product description">
                        </td>
                        <td>
                            <input type="number" name="items[0][price]" class="form-control price-input" oninput="calculateRow(this)" required placeholder="0">
                        </td>
                        <td>
                            <input type="number" name="items[0][qty]" class="form-control qty-input" value="1" oninput="calculateRow(this)" required>
                        </td>
                        <td>
                            <input type="text" class="form-control subtotal-input" readonly>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">x</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Create Invoice</button>
</form>

<script>
    let itemIndex = 1;
    function addRow() {
        const table = document.getElementById('itemsTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        row.innerHTML = `
            <td><input type="text" name="items[${itemIndex}][description]" class="form-control" required placeholder="Service or product description"></td>
            <td><input type="number" name="items[${itemIndex}][price]" class="form-control price-input" oninput="calculateRow(this)" required placeholder="0"></td>
            <td><input type="number" name="items[${itemIndex}][qty]" class="form-control qty-input" value="1" oninput="calculateRow(this)" required></td>
            <td><input type="text" class="form-control subtotal-input" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">x</button></td>
        `;
        itemIndex++;
    }

    function removeRow(btn) {
        const row = btn.parentNode.parentNode;
        if(document.querySelectorAll('#itemsTable tbody tr').length > 1) {
            row.parentNode.removeChild(row);
        } else {
            alert('At least one item is required.');
        }
    }

    function calculateRow(input) {
        const row = input.parentNode.parentNode;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const qty = parseInt(row.querySelector('.qty-input').value) || 0;
        const subtotal = price * qty;
        row.querySelector('.subtotal-input').value = subtotal.toLocaleString('id-ID');
    }
</script>
@endsection
