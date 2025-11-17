<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF; // from the DomPDF package
use App\Models\Order;

class InvoiceController extends Controller
{
    public function exportPdf($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        $pdf = PDF::loadView('pdf.invoice', compact('order'));

        return $pdf->download('invoice_'.$order->id.'.pdf');
        // or: return $pdf->stream();
    }
}
