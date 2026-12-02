<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function purchase(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
        ]);

        DB::beginTransaction();
        try {
            $product = Product::lockForUpdate()->findOrFail($request->product_id);

            if ($product->stock <= 0) {
                DB::rollback();
                return response()->json(['message' => '在庫がありません'], 400);
            }

            $product->decrement('stock');
            Sale::create([
                'product_id' => $product->id,
            ]);

            DB::commit();
            return response()->json(['message' => '購入が完了しました'], 200);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => '購入処理に失敗しました'], 500);
        }
    }
}
