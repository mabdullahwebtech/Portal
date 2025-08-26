<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label for="keyword">Keyword:</label>
    <input type="text" name="keyword" required>

    <label for="sold_by">Sold By:</label>
    <input type="text" name="sold_by">

    <label for="description">Description:</label>
    <textarea name="description" required></textarea>

    <input type="hidden" name="admin_id" value="{{ Auth::user()->id }}">

    <label for="image">Product Image:</label>
    <input type="file" name="image" accept="image/*" required>

    <label for="quantity">Quantity:</label>
    <input type="number" name="quantity" min="1" required>

    <button type="submit">Add Product</button>
</form>
