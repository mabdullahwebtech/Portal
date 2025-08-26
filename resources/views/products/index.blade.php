<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        img {
            width: 80px;
            height: auto;
            border-radius: 5px;
        }
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .view-button, .reserve-button {
            padding: 6px 10px;
            border-radius: 5px;
            text-align: center;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        .view-button {
            background-color: #007bff;
            color: white;
        }
        .reserve-button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }
        .reserve-button:hover {
            background-color: #218838;
        }
        .view-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Keyword</th>
                <th>Sold By</th>
                <th>Quantity</th>
                <th>PMM</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td><img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"></td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->sold_by }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ $product->admin->name ?? 'N/A' }}</td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('product.view', $product->id) }}" class="view-button">View</a>
                            @if ($product->quantity > 0)
                                <form action="{{ route('reserve', $product->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="reserve-button">Reserve</button>
                                </form>
                            @else
                                <p>Out of stock</p>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
