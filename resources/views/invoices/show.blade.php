@extends('layouts.bootstrap')

@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Invoice #{{ $invoice->invoice_number }}</h5>
        <div>
            <a href="{{ route('invoices.download', $invoice) }}" class="btn btn-primary btn-sm" target="_blank">Download PDF</a>
            <a href="{{ route('invoices.index') }}" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="mb-3">From:</h6>
                <div><strong>PT Your ISP Company</strong></div>
                <div>123 ISP Street</div>
                <div>Jakarta, Indonesia</div>
                <div>Email: billing@isp.com</div>
                <div>Phone: +62 21 12345678</div>
            </div>
            <div class="col-sm-6 text-sm-end">
                <h6 class="mb-3">To:</h6>
                <div><strong>{{ $invoice->customer->name }}</strong></div>
                <div>{{ $invoice->customer->address }}</div>
                <div>Email: {{ $invoice->customer->email }}</div>
                <div>Phone: {{ $invoice->customer->phone }}</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-end">Price</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Subtotal</th>
                        <th class="text-end">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end">VAT (11%)</th>
                        <th class="text-end">Rp {{ number_format($invoice->vat, 0, ',', '.') }}</th>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th class="text-end"><strong>Rp {{ number_format($invoice->total, 0, ',', '.') }}</strong></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
