<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
// use App\Http\Controllers\Validator;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        // return response()->json(['products' => $products]);
        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $validatedData = $request->validate([
        //     'name' => 'required',
        //     'price' => 'required|numeric',
        //     'stock' => 'required|integer',
        // ]);

        // $products = Product::create($request->all());

        // return response()->json(['products' => $products]);


        $validatedData = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:50'],
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ], [
            'name.required' => 'nama harus ada',
            'name.string' => 'nama harus string',
            'name.max' => 'nama maksimal 50 karakter',
            'price.required' => 'price harus ada',
            'price.numeric' => 'price harus numerik',
            'stock.required' => 'stok harus ada',
            'stock.integer' => 'stok harus integer',
        ]);

        if ($validatedData->fails()) {
            return response()->json([
                'errors'  => $validatedData->errors()
            ], 422);
        }


        $products = Product::create($request->all());
        return response()->json(['message' => "Produk berhasil disimpan..."], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $product = Product::find($id);

        // if ($product) {
        //     return response()->json(['product' => $product]);
        // } else {
        //     return response()->json(['message' => "Produk Tidak Ditemukan..."], 404);
        // }

        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $validatedData = $request->validate([
        //     'name' => 'required',
        //     'price' => 'required|numeric',
        //     'stock' => 'required|integer',
        // ]);

        // $product = Product::find($id);

        // if (!$product) {
        //     return response()->json(['message' => "Produk Tidak Ditemukan..."], 404);
        // }

        // $product->update($validatedData);
        // return response()->json(['message' => "Produk Berhasil diupdate...", 'product' => $product]);

        $validatedData = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:50'],
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ], [
            'name.required' => 'nama harus ada',
            'name.string' => 'nama harus string',
            'name.max' => 'nama maksimal 50 karakter',
            'price.required' => 'price harus ada',
            'price.numeric' => 'price harus numerik',
            'stock.required' => 'stok harus ada',
            'stock.integer' => 'stok harus integer',
        ]);

        if ($validatedData->fails()) {
            return response()->json([
                'errors'  => $validatedData->errors()
            ], 422);
        }

        $product = Product::findOrFail($id);

        $product->update($request->all());

        return response()->json(['message' => "Produk Berhasil diupdate...", 200]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // $product = Product::find($id);

        // if (!$product) {
        //     return response()->json(['message' => "Produk Tidak Ditemukan..."], 404);
        // }

        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json(['message' => "Produk Berhasil dihapus..."]);
    }
}
