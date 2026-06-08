<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR Incomplete Tasks per Staff ({{$exported_at}} CST)</th>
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
        <th>Name</th>

        <th>AR($) - Overdue</th>
        <th>AR($) - Ontime </th>

        <th>Incomplete Task Count - Overdue</th>
        <th>Incomplete Task Count - Ontime</th>

        <th>Percent(%) - this staff member's AR($) (Overdue (col B) and Ontime (col C)) as a percentage of the Total AR($) (sum of col B and C)</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->first_name}}  {{$item->last_name}}</td>

            <td>{{ $extension == 'csv' ? number_format($item->total_overdue, 2) : $item->total_overdue }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total_ontime, 2) : $item->total_ontime }}</td>

            <td>{{ $extension == 'csv' ? number_format($item->count_overdue) : $item->total_overdue}}</td>
            <td>{{ $extension == 'csv' ? number_format($item->count_ontime) : $item->count_ontime }}</td>

            <td>{{ $item->total > 0 ? ($extension == 'csv' ? number_format($item->total*100/$item->totalSum, 1) : $item->total*100/$item->totalSum ) : 0}}%</td>
        </tr>
    @endforeach
    </tbody>
</table>
