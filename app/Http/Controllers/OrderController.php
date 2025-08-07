<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Wilaya;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with("product")->orderBy("created_at", "desc")->paginate(10);
        return response()->json([
            "orders" => $orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'wilaya' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
            'delivery_method' => 'nullable|string|max:255',
        ]);
        $wilaya = Wilaya::where('name', $data['wilaya'])->first();
        $product = Product::where('id', $data['product_id'])->first();

        $delivery_price = $data['delivery_method'] == 'home' ? $wilaya->home_delivery_price : $wilaya->desk_delivery_price;
        $priceWithoutDelivery = $product->price * $data['quantity'];

        $data['total_price'] = $priceWithoutDelivery + $delivery_price;

        $order = Order::create($data);

        return response()->json([
            "message" => "Order created successfully.",
            "order" => $order,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order = Order::with(['product'])->where("id", $order->id)->first();
        $wilaya = Wilaya::where("name", $order->wilaya)->first();

        return response()->json([
            "order" => $order,
            "wilayaOrder" => $wilaya
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'wilaya' => 'sometimes|string|max:100',
            'address' => 'nullable|string|max:255',
            'product_id' => 'sometimes|exists:products,id',
            'quantity' => 'sometimes|integer|min:1',
            'total_price' => 'sometimes|numeric|min:0',
            'delivery_method' => 'nullable|string|max:255',
            'status' => 'nullable|in:en attente,confirmé,en livraison,livré,retour',
        ]);

        $order->update($data);

        return response()->json([
            "message" => "Order updated successfully.",
            "order" => $order
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return response()->json([
            "message" => "Order deleted successfully."
        ]);
    }
}
