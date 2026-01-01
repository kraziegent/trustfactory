<html>
<body>
<h2>Daily Sales Report - {{ $date }}</h2>
@if(count($items) === 0)
    <p>No products sold today.</p>
@else
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Revenue</th>
            </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
            <tr>
                <td>{{ $item['product']->name ?? 'Unknown' }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>{{ number_format($item['revenue'], 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
</body>
</html>
