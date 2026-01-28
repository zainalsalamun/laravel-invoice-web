<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $customersCount = Customer::count();
        $servicesCount = Service::count();
        $invoicesCount = Invoice::count();
        $recentInvoices = Invoice::with('customer')->latest()->take(5)->get();

        return view('dashboard', compact('customersCount', 'servicesCount', 'invoicesCount', 'recentInvoices'));
    }
}
