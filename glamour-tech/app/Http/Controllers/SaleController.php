<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_ordered' => 'required|integer|min:1',
            'customer_name' => 'nullable|string|max:255',
        ]);

        try {
            DB::beginTransaction();
            $product = Product::findOrFail($request->product_id);

            if ($product->stock_level < $request->quantity_ordered) {
                return response()->json(['message' => 'No hay suficiente stock disponible.'], 400);
            }

            $total_paid = $product->unit_price * $request->quantity_ordered;

            $product->stock_level -= $request->quantity_ordered;
            $product->save();

            $sale = Sale::create([
                'product_id' => $product->id,
                'quantity_ordered' => $request->quantity_ordered,
                'total_paid' => $total_paid,
                'customer_name' => $request->customer_name ?? 'Invitado',
            ]);

            DB::commit();

            return response()->json([
                'message' => '¡Pedido realizado con éxito!',
                'sale' => $sale,
                'product' => $product
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error al procesar el pedido: ' . $e->getMessage()], 500);
        }
    }
}
