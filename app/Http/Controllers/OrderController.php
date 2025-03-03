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
        $pizzas = [];
        foreach ($order->pizzas as $orderPizza) {
            $pizza               = $orderPizza->pizza;
            $pizza->quantity     = $orderPizza->quantity;
            $pizza->total_price  = $orderPizza->quantity * $pizza->{$orderPizza->size . '_price'};
            $pizza->single_price = $pizza->{$orderPizza->size . '_price'};
            $pizza->size         = $orderPizza->size;
            $pizzas[]            = $pizza;
        }
        return view('order.show', ['order' => $order, 'pizzas' => $pizzas]);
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
                    return redirect()->route('order.show', ['id' => $order->id]);
                }
                $orderPizza->save();
                return redirect()->route('order.show', ['id' => $order->id]);
            }
        }
        OrderPizza::create([
            'order_id' => $order->id,
            'pizza_id' => $data["pizza_id"],
            'quantity' => $data["quantity"],
            'size'     => $data["size"],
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