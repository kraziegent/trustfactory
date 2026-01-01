<html>
<body>
<h2>Low stock alert</h2>

@if(!empty($products))
    <p>The following products are running low on stock:</p>
    <table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;width:100%">
        <thead>
            <tr>
                <th align="left">Product</th>
                <th align="right">Current Qty</th>
                <th align="right">Threshold</th>
                <th align="right">Price</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $p['name'] }}</td>
                    <td align="right">{{ $p['stock_quantity'] }}</td>
                    <td align="right">{{ $p['low_stock_count'] }}</td>
                    <td align="right">{{ $p['price'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No low stock products detected.</p>
@endif

<p>Please restock as appropriate.</p>
</body>
</html>
