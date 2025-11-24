<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $totalValue = $products->sum('total_value');
        
        // Save to JSON file
        $this->saveToJson($products);
        
        return view('products.index', compact('products', 'totalValue'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity_in_stock' => 'required|integer|min:0',
            'price_per_item' => 'required|numeric|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity_in_stock' => 'required|integer|min:0',
            'price_per_item' => 'required|numeric|min:0',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        
        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
    
    /**
     * Save products data to a JSON file
     */
    private function saveToJson($products)
    {
        $data = [
            'products' => $products->map(function($product) {
                return [
                    'product_name' => $product->product_name,
                    'quantity_in_stock' => $product->quantity_in_stock,
                    'price_per_item' => $product->price_per_item,
                    'datetime_submitted' => $product->created_at->toDateTimeString(),
                    'total_value' => $product->total_value
                ];
            }),
            'total_value_sum' => $products->sum('total_value'),
            'last_updated' => now()->toDateTimeString()
        ];
        
        Storage::put('products.json', json_encode($data, JSON_PRETTY_PRINT));
    }
    
    /**
     * Export products data in JSON or XML format
     */
    public function export($format = 'json')
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        $totalValue = $products->sum('total_value');
        
        $data = [
            'products' => $products->map(function($product) {
                return [
                    'product_name' => $product->product_name,
                    'quantity_in_stock' => $product->quantity_in_stock,
                    'price_per_item' => $product->price_per_item,
                    'datetime_submitted' => $product->created_at->toDateTimeString(),
                    'total_value' => $product->total_value
                ];
            }),
            'total_value_sum' => $totalValue,
            'last_updated' => now()->toDateTimeString()
        ];
        
        if ($format === 'xml') {
            $xml = new \SimpleXMLElement('<?xml version="1.0"?><products></products>');
            $this->arrayToXml($data, $xml);
            
            return response($xml->asXML(), 200, [
                'Content-Type' => 'application/xml',
                'Content-Disposition' => 'attachment; filename=products_'.now()->format('Y-m-d').'.xml'
            ]);
        }
        
        // Default to JSON
        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename=products_'.now()->format('Y-m-d').'.json'
        ], JSON_PRETTY_PRINT);
    }
    
    /**
     * Convert array to XML
     */
    private function arrayToXml($data, &$xml) {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                if (is_numeric($key)) {
                    $key = 'product';
                }
                $subnode = $xml->addChild($key);
                $this->arrayToXml($value, $subnode);
            } else {
                $xml->addChild("$key", htmlspecialchars("$value"));
            }
        }
    }
}
