<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR (Incomplete Workflow) per Facility ({{$exported_at}} CST)</th>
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
        <th>Facility</th>
        <th>AR($) due to Incomplete Workflow * Overdue</th>
        <th>AR($) due to Incomplete Workflow * Ontime</th>

        <th>Percent(%)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total_overdue, 3) : $item->total_overdue }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total_ontime, 3) : $item->total_ontime }}</td>
            <td>{{ $item->total > 0 ? ($extension == 'csv' ? number_format($item->total*100/$item->totalSum, 3) : $item->total*100/$item->totalSum) : 0 }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
