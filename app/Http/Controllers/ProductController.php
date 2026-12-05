<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
public function __construct()
{
     $this->middleware('auth');
}
     /**
     * 商品新規登録画面の表示
     * 
     * @return \Illuminate\View\View
     */

     public function create()
{
     $companies = Company::all();

     return view('products.create', compact('companies'));
}

/**
* 商品新規登録処理
*/
public function store(ProductRequest $request)
{
     $imgPath = null;
     if ($request->hasFile('img_path')) {
          $imgPath = $request->file('img_path')->store('images', 'public');
     }
     
     DB::beginTransaction();
     try {
          $model = new Product();
          $model->registProduct($request, $imgPath);
          DB::commit();
     } catch (\Exception $e) {
          DB::rollback();
          return back();
     }

     return redirect()->route('products.create');
}
/**
 * 商品詳細画面の表示
 */
public function show($id)
{
     $product = Product::findOrFail($id);

     return view('products.show', compact('product'));
}

/**
 * 商品編集画面の表示
 */
public function edit($id)
{
     $product = Product::findOrFail($id);
     $companies = Company::all();

     return view('products.edit', compact('product', 'companies'));
}
/**
 * 商品更新処理
 */
public function update(ProductRequest $request, $id)
{
     $imgPath = null;
     if ($request->hasFile('img_path')) {
          $imgPath = $request->file('img_path')->store('images', 'public');
     }

     DB::beginTransaction();
     try {
          $model = new Product();
          $model->updateProduct($request, $id, $imgPath);
          DB::commit();
     } catch (\Exception $e) {
          DB::rollback();
          return back();
     }

     return redirect()->route('products.edit', $id);
}

public function index(Request $request)
     {
          $keyword   = $request->input('keyword');
          $companyId = $request->input('company_id');
          $minPrice  = $request->input('min_price');
          $maxPrice  = $request->input('max_price');
          $minStock  = $request->input('min_stock');
          $maxStock  = $request->input('max_stock');
          $sort      = $request->input('sort', 'id');
          $direction = $request->input('direction', 'desc');

          $model = new Product();
          $products = $model->getList($keyword, $companyId, $minPrice, $maxPrice, $minStock, $maxStock, $sort, $direction);

          if ($request->ajax()) {
               return response()->json(['products' => $products]);
     }

     $companies = Company::all();
     return view('products.index', compact('products', 'companies'));
     }

     public function destroy(Request $request, $id)
     {
          DB::beginTransaction();
          try {
               $model = new Product();
               $model->deleteProduct($id);
               DB::commit();
          } catch (\Exception $e) {
               DB::rollback();
               if ($request->ajax()) {
               return response()->json(['success' => false], 500);
          }
          return back();
          }

          if ($request->ajax()) {
          return response()->json(['success' => true]);
     }

     return redirect()->route('products.index');
}
}