<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR per Incomplete Workflow ({{$exported_at}} CST)</th>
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
        <th>Workflow</th>
        <th>AR($)</th>

        <th>Percent(%)</th>
        <th>Workflow associated with</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total, 3) : $item->total }}</td>
            <td>{{ $item->total > 0 ? ($extension == 'csv' ? number_format($item->total*100/$item->totalSum, 3) : $item->total*100/$item->totalSum) : 0 }}</td>
            <td>{{ $item->type }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
