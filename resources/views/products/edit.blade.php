<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Product</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('products.update', $product) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="product_name" name="product_name" 
                                       value="{{ old('product_name', $product->product_name) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="quantity_in_stock" class="form-label">Quantity in Stock</label>
                                <input type="number" class="form-control" id="quantity_in_stock" name="quantity_in_stock" 
                                       value="{{ old('quantity_in_stock', $product->quantity_in_stock) }}" min="0" required>
                            </div>
                            <div class="mb-3">
                                <label for="price_per_item" class="form-label">Price per Item</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" class="form-control" id="price_per_item" 
                                           name="price_per_item" value="{{ old('price_per_item', $product->price_per_item) }}" min="0" required>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
                                <button type="submit" class="btn btn-primary">Update Product</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
