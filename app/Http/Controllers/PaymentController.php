<?php
// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.user')->orderBy('created_at', 'desc')->get();
        return view('payments.index', compact('payments'));
    }

    public function create(Order $order)
    {
        if ($order->payment) {
            return redirect()->route('payments.show', $order->payment)->with('error', 'Payment already processed for this order.');
        }
        
        return view('payments.create', compact('order'));
    }

    public function store(Request $request, Order $order)
    {
        $validated = $request->validate([
            'amount_paid' => 'required|numeric|min:' . $order->total_amount,
            'payment_method' => 'required|in:cash,gcash,bank_transfer,other',
            'remarks' => 'nullable|string'
        ]);

        $change = $validated['amount_paid'] - $order->total_amount;

        $payment = Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $validated['amount_paid'],
            'change_given' => $change,
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'paid',
            'paid_at' => now(),
            'remarks' => $validated['remarks']
        ]);

        $order->status = 'completed';
        $order->save();

        return redirect()->route('payments.show', $payment)->with('success', 'Payment processed successfully!');
    }

    public function show(Payment $payment)
    {
        $payment->load('order.user', 'order.orderItems.riceProduct');
        return view('payments.show', compact('payment'));
    }
}