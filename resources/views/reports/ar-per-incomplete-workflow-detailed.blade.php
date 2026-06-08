<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR Per Incomplete Workflow ({{$exported_at}} CST)</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th colspan="3">Powered by {{env('POWERED_BY')}} Workflows</th>
    </tr>
    <tr>
        <th>Facility selected: {{$facilities}}</th>
    </tr>
    <tr></tr>
    <tr>
        <th>Workflow Name</th>
        <th>Facility Name</th>
        <th>Resident Name and ID</th>
        <th>AR($)</th>
        <th>Payer Type</th>
        <th>Payer Name</th>
        <th>Workflow associated with</th>
        <th>Bucket Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data['incompleteWorkflows'] as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $item->facility_name ?? '' }}</td>
            <td>{{ $item->resident_first_name ?? '' }} {{ $item->resident_last_name ?? '' }} ({{ $item->resident_id ?? '' }})</td>
            <td>{{ $extension == 'csv' ? number_format($item->total, 3) : $item->total }}</td>
            <td>{{ $item->payer_type ?? '' }}</td>
            <td>{{ $item->payer_name ?? '' }}</td>
            <td>{{ $item->type ?? '' }}</td>
            <td>{{ $item->bucket_date ?? '' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
