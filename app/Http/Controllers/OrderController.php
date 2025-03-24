<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPizza;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ReorderRequest;
use App\Http\Requests\OrderAddRequest;
use App\Http\Requests\OrderSubmitRequest;
use App\Http\Requests\OrderDeliveryRequest;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::user()->id)->where('is_placed', true)->get();

        foreach ($orders as $order) {
            $order->total_price = 0;
            foreach ($order->pizzas as $orderPizza) {
                $pizza = $orderPizza->pizza;
                $order->total_price += $orderPizza->quantity * $pizza->{$orderPizza->size . '_price'};
            }
        }

        return view('order.previous', ['orders' => $orders]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function submit(OrderSubmitRequest $request)
    {
        $data    = $request->validated();
        $orderId = $data["order_id"];
        $order   = Order::find($orderId);
        if ($order === null || $order->user_id != Auth::user()->id) {
            return back()->withErrors('This order is not yours. You cannot submit it.');
        }
        if ($order->pizzas->count() == 0) {
            return back()->withErrors('You must have at least one pizza in your order.');
        }
        if ($order->is_placed) {
            return back()->withErrors('This order has already been placed.');
        }
        $order->is_placed = true;
        $order->save();
        return redirect()->route('order.show', ['id' => $order->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(String $orderId)
    {
        $order = Order::find($orderId);
        if ($order === null || $order->user_id != Auth::user()->id) {
            return redirect()->route('dashboard');
        }
        $pizzas             = [];
        $order->total_price = 0;
        foreach ($order->pizzas as $orderPizza) {
            $pizza               = $orderPizza->pizza;
            $pizza->quantity     = $orderPizza->quantity;
            $pizza->total_price  = $orderPizza->quantity * $pizza->{$orderPizza->size . '_price'};
            $pizza->single_price = $pizza->{$orderPizza->size . '_price'};
            $pizza->size         = $orderPizza->size;
            $pizzas[]            = $pizza;
            $order->total_price += $pizza->total_price;
        }
        if ($order->is_placed) {
            return view('order.placed', ['order' => $order, 'pizzas' => $pizzas]);
        } else {
            return view('order.show', ['order' => $order, 'pizzas' => $pizzas]);
        }
    }

    /**
     *
     */
    public function add(OrderAddRequest $request)
    {
        $order       = $request->user()->current_order();
        $data        = $request->validated();
        $orderPizzas = $order->pizzas;
        foreach ($orderPizzas as $orderPizza) {
            if ($orderPizza->pizza_id == $data["pizza_id"] && $orderPizza->size == $data["size"]) {
                $orderPizza->quantity += $data["quantity"];
                if ($orderPizza->quantity <= 0) {
                    $orderPizza->delete();
                    return back()->with('success', 'Pizza removed from order.');
                }
                $orderPizza->save();
                return back()->with('success', 'Pizza added to order.');
            }
        }
        OrderPizza::create([
            'order_id' => $order->id,
            'pizza_id' => $data["pizza_id"],
            'quantity' => $data["quantity"],
            'size'     => $data["size"],
        ]);
        return back()->with('success', 'Pizza added to order.');
    }

    /**
     * Update delivery field.
     */
    public function delivery(OrderDeliveryRequest $request)
    {
        $data  = $request->validated();
        $order = Order::find($data['order_id']);
        if ($order === null || $order->user_id != Auth::user()->id) {
            return redirect()->route('dashboard');
        }
        $order->is_delivery = $data['is_delivery'] == 1;
        $order->save();
        return redirect()->route('order.show', ['id' => $order->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function reorder(ReorderRequest $request)
    {
        $data      = $request->validated();
        $old_order = Order::find($data['order_id']);
        if ($old_order === null || $old_order->user_id != Auth::user()->id) {
            return back()->withErrors('This order is not yours. You cannot reorder it.');
        }
        // Ignore this error, it doesn't know that I made this method.
        // src: app/Models/User.php
        $current_order = Auth::user()->current_order();
        foreach ($current_order->pizzas as $orderPizza) {
            $orderPizza->delete();
        }
        foreach ($old_order->pizzas as $orderPizza) {
            OrderPizza::create([
                'order_id' => $current_order->id,
                'pizza_id' => $orderPizza->pizza_id,
                'quantity' => $orderPizza->quantity,
                'size'     => $orderPizza->size,
            ]);
        }
        return redirect()->route('order.show', ['id' => $current_order->id]);
    }
}
