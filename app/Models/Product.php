<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'product_name',
        'price',
        'stock',
        'comment',
        'img_path',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function registProduct($data, $imgPath = null)
    {
        $product = new self();
        $product->company_id   = $data->company_id;
        $product->product_name = $data->product_name;
        $product->price        = $data->price;
        $product->stock        = $data->stock;
        $product->comment      = $data->comment;
        $product->img_path     = $imgPath;
        $product->save();
    }

    public function updateProduct($data, $id, $imgPath = null)
    {
        $product = self::findOrFail($id);
        $product->company_id   = $data->company_id;
        $product->product_name = $data->product_name;
        $product->price        = $data->price;
        $product->stock        = $data->stock;
        $product->comment      = $data->comment;
        if ($imgPath !== null) {
            $product->img_path = $imgPath;
        }
        $product->save();
    }

    public function getList($keyword =null, $companyId = null, $minPrice = null, $maxPrice = null, $minStock = null, $maxStock = null, $sort = 'id', $direction = 'desc')
    {
        $query = self::with('company');

        if (!empty($keyword)) {
            $query->where('product_name', 'like', '%' . $keyword . '%');
        }
        if (!empty($companyId)) {
            $query->where('company_id', $companyId);
        }
        if ($minPrice !== null && $minPrice !== '') {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $query->where('price', '<=', $maxPrice);
        }
        if ($minStock !== null && $minStock !== '') {
            $query->where('stock', '>=', $minStock);
        }
        if ($maxStock !== null && $maxStock !== '') {
            $query->where('stock', '<=', $maxStock);
        }

        $allowedSorts = ['id', 'product_name', 'price', 'stock', 'company_id'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'id';
        }

    $allowedSorts = ['id', 'product_name', 'price', 'stock', 'company_id'];
    if (!in_array($sort, $allowedSorts)) {
        $sort = 'id';
    }
    $direction = ($direction === 'asc') ? 'asc': 'desc';
    
    return $query->orderBy($sort, $direction)->get();
}
public function deleteProduct($id)
{
        $product = self::findOrFail($id);
        $product->delete(); 
}
}
