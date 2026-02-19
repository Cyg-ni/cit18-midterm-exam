<!DOCTYPE html>
<html>
<head>
    <title>Gadget Store</title>
</head>
<body>
    <h1>Gadget Inventory</h1>

    <div style="border: 1px solid black; margin-bottom: 10px; padding: 10px;">
        <h3>Product 1: {{ $products[0]['name'] }}</h3>
        <p>Brand: {{ $products[0]['brand'] }}</p>
        <p>Price: ${{ $products[0]['price'] }}</p>
    </div>

    <div style="border: 1px solid black; margin-bottom: 10px; padding: 10px;">
        <h3>Product 2: {{ $products[1]['name'] }}</h3>
        <p>Brand: {{ $products[1]['brand'] }}</p>
        <p>Price: ${{ $products[1]['price'] }}</p>
    </div>

    <div style="border: 1px solid black; margin-bottom: 10px; padding: 10px;">
        <h3>Product 3: {{ $products[2]['name'] }}</h3>
        <p>Brand: {{ $products[2]['brand'] }}</p>
        <p>Price: ${{ $products[2]['price'] }}</p>
    </div>
</body>
</html>