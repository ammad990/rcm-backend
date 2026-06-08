<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR per Payer ({{$exported_at}} CST)</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th>Powered by {{env('POWERED_BY')}} Workflows</th>
    </tr>
    <tr>
        <th>Facility selected:{{$facilities}}</th>
    </tr>
    <tr></tr>
    <tr>
        <th>Payer</th>
        <th>Payer code</th>
        <th>Payer code 2</th>
        <th>AR($)</th>
        <th>Percent(%)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->desc }}</td>
            <td>{{ $item->code }}</td>
            <td>{{ $item->code2 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total, 3) : $item->total }}</td>
            <td>{{ $item->total > 0 ? ($extension == 'csv' ? number_format($item->total*100/$item->totalSum, 3) : $item->total*100/$item->totalSum) : 0 }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
