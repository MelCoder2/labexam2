<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\RiceProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'orderItems.riceProduct')->orderBy('created_at', 'desc')->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $riceProducts = RiceProduct::where('stock_quantity', '>', 0)->get();
        return view('orders.create', compact('riceProducts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.rice_product_id' => 'required|exists:rice_products,id',
            'items.*.quantity_kg' => 'required|numeric|min:0.1'
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => 0,
                'status' => 'pending'
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $riceProduct = RiceProduct::find($item['rice_product_id']);
                
                if ($riceProduct->stock_quantity < $item['quantity_kg']) {
                    throw new \Exception("Insufficient stock for {$riceProduct->name}");
                }

                $subtotal = $riceProduct->price_per_kg * $item['quantity_kg'];
                $totalAmount += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'rice_product_id' => $item['rice_product_id'],
                    'quantity_kg' => $item['quantity_kg'],
                    'price_per_kg' => $riceProduct->price_per_kg,
                    'subtotal' => $subtotal
                ]);

                $riceProduct->stock_quantity -= $item['quantity_kg'];
                $riceProduct->save();
            }

            $order->total_amount = $totalAmount;
            $order->save();

            DB::commit();
            
            return redirect()->route('payments.create', ['order' => $order->id])->with('success', 'Order created! Please process payment.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load('user', 'orderItems.riceProduct', 'payment');
        return view('orders.show', compact('order'));
    }
}