<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Customer;
use App\Models\Service;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('customer')->latest()->paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::all();
        $services = Service::all();
        return view('invoices.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        $vat = $subtotal * 0.11;
        $total = $subtotal + $vat;

        $invoiceNumber = $this->generateInvoiceNumber($request->invoice_date);

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => $request->customer_id,
            'invoice_date' => $request->invoice_date,
            'due_date' => $request->due_date,
            'subtotal' => $subtotal,
            'vat' => $vat,
            'total' => $total,
            'status' => 'draft',
        ]);

        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'description' => $item['description'],
                'price' => $item['price'],
                'qty' => $item['qty'],
                'subtotal' => $item['price'] * $item['qty'],
            ]);
        }

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'items']);
        return view('invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['customer', 'items']);
        $pdf = Pdf::loadView('invoices.pdf', compact('invoice'));
        $filename = 'Invoice-' . str_replace('/', '-', $invoice->invoice_number) . '.pdf';
        return $pdf->download($filename);
    }

    private function generateInvoiceNumber($date)
    {
        $month = date('m', strtotime($date));
        $year = date('Y', strtotime($date));
        $count = Invoice::whereYear('invoice_date', $year)
            ->whereMonth('invoice_date', $month)
            ->count() + 1;
        
        $number = str_pad($count, 3, '0', STR_PAD_LEFT);
        
        return "GMDP/{$number}/RMN/{$month}/{$year}";
    }
}
