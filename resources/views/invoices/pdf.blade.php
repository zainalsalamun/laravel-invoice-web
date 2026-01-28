<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            margin-bottom: 30px;
        }
        .company-logo {
            float: left;
            width: 100px;
            height: 50px;
            background: #eee;
            text-align: center;
            line-height: 50px;
            font-weight: bold;
            color: #888;
        }
        .company-info {
            text-align: right;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .invoice-details {
            margin-top: 30px;
            margin-bottom: 30px;
            width: 100%;
        }
        .invoice-details td {
            vertical-align: top;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table.items th, table.items td {
            border: 1px solid #ddd;
            padding: 10px;
        }
        table.items th {
            background-color: #f8f9fa;
            text-align: left;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 50px;
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        .payment-info {
            float: left;
            width: 60%;
        }
        .signature {
            float: right;
            width: 30%;
            text-align: center;
        }
        .signature-line {
            margin-top: 70px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    <div class="header clearfix">
        <div class="company-logo">
            LOGO
        </div>
        <div class="company-info">
            <div class="company-name">PT Your ISP Company</div>
            <div>Gedung Cyber 1, Lt. 3</div>
            <div>Jl. Kuningan Barat No. 8, Jakarta Selatan 12710</div>
            <div>Email: billing@isp.com | Telp: 021-12345678</div>
        </div>
    </div>

    <div class="invoice-details">
        <table width="100%">
            <tr>
                <td width="55%">
                    <strong>Kepada:</strong><br>
                    <div style="margin-top: 5px; font-size: 16px; font-weight: bold;">{{ $invoice->customer->name }}</div>
                    <div style="margin-top: 5px;">
                        {!! nl2br(e($invoice->customer->address)) !!}
                    </div>
                </td>
                <td width="45%" style="text-align: right;">
                    <h2 style="color: #0d6efd; margin-top: 0;">INVOICE</h2>
                    <table width="100%" style="font-size: 13px;">
                        <tr>
                            <td style="border: none; padding: 2px; text-align: right;">Nomor Tagihan :</td>
                            <td style="border: none; padding: 2px; text-align: right;"><strong>{{ $invoice->invoice_number }}</strong></td>
                        </tr>
                        <tr>
                            <td style="border: none; padding: 2px; text-align: right;">Tanggal Tagihan :</td>
                            <td style="border: none; padding: 2px; text-align: right;">{{ $invoice->invoice_date->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td style="border: none; padding: 2px; text-align: right;">Jatuh Tempo :</td>
                            <td style="border: none; padding: 2px; text-align: right;">{{ $invoice->due_date->format('d/m/Y') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="45%">Keterangan</th>
                <th width="15%" class="text-right">Harga</th>
                <th width="10%" class="text-center">Qty</th>
                <th width="25%" class="text-right">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->description }}</td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-center">{{ $item->qty }}</td>
                <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-right"><strong>DPP (Subtotal)</strong></td>
                <td class="text-right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-right"><strong>VAT / PPN (11%)</strong></td>
                <td class="text-right">Rp {{ number_format($invoice->vat, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="4" class="text-right" style="background-color: #f8f9fa;"><strong>Total Tagihan</strong></td>
                <td class="text-right" style="background-color: #f8f9fa; color: #0d6efd;"><strong>Rp {{ number_format($invoice->total, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer clearfix">
        <div class="payment-info">
            <strong>Informasi Pembayaran:</strong><br>
            Bank BCA<br>
            No. Rekening: 1234567890<br>
            A.n PT Your ISP Company<br>
            <br>
            <em>Catatan: Mohon cantumkan nomor invoice pada berita transfer.</em>
        </div>
        <div class="signature">
            <div>Jakarta, {{ $invoice->invoice_date->format('d F Y') }}</div>
            <br><br><br>
            <div class="signature-line">
                <strong>John Doe</strong><br>
                Finance Manager
            </div>
        </div>
    </div>
</body>
</html>
