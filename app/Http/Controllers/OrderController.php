<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderPizza;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\OrderAddRequest;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        return view('order.show', ['order' => $order, 'pizzas' => $order->pizzas]);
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
            if ($orderPizza->pizza_id == $data["pizza_id"]) {
                $orderPizza->quantity += $data["quantity"];
                $orderPizza->save();
                return redirect()->route('order.show', ['id' => $order->id]);
            }
        }
        OrderPizza::create([
            'order_id' => $order->id,
            'pizza_id' => $data["pizza_id"],
            'quantity' => $data["quantity"],
        ]);
        return redirect()->route('order.show', ['id' => $order->id]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}