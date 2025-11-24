<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Products Management</h1>
        
        <!-- Add Product Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Add New Product</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="product_name" class="form-label">Product Name</label>
                            <input type="text" class="form-control" id="product_name" name="product_name" required>
                        </div>
                        <div class="col-md-3">
                            <label for="quantity_in_stock" class="form-label">Quantity in Stock</label>
                            <input type="number" class="form-control" id="quantity_in_stock" name="quantity_in_stock" min="0" required>
                        </div>
                        <div class="col-md-3">
                            <label for="price_per_item" class="form-label">Price per Item</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" class="form-control" id="price_per_item" name="price_per_item" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">Add Product</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card">
            <div class="card-header">
                <h5>Products List</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Quantity in Stock</th>
                                <th>Price per Item</th>
                                <th>Date/Time Submitted</th>
                                <th>Total Value</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $product->product_name }}</td>
                                    <td>{{ $product->quantity_in_stock }}</td>
                                    <td>${{ number_format($product->price_per_item, 2) }}</td>
                                    <td>{{ $product->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td>${{ number_format($product->total_value, 2) }}</td>
                                    <td class="d-flex gap-2">
                                        <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No products found. Add your first product above.</td>
                                </tr>
                            @endforelse
                            @if($products->isNotEmpty())
                                <tr class="table-active fw-bold">
                                    <td colspan="4" class="text-end">Total Value of All Products:</td>
                                    <td>${{ number_format($totalValue, 2) }}</td>
                                    <td></td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- JSON/XML Export Buttons -->
        <div class="mt-3 d-flex justify-content-end gap-2">
            <a href="{{ route('products.export', ['format' => 'json']) }}" class="btn btn-outline-primary">Export as JSON</a>
            <a href="{{ route('products.export', ['format' => 'xml']) }}" class="btn btn-outline-secondary">Export as XML</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
