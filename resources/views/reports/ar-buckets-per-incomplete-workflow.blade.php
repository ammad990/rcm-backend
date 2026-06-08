<table>
    <thead>
    <tr>
        <th style="font-weight: bold;font-size: 14px; height: 20px">AR Buckets per Incomplete Workflows ({{$exported_at}} CST)</th>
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
        <th>current</th>
        <th>30</th>
        <th>60</th>
        <th>90</th>
        <th>120</th>
        <th>150</th>
        <th>180</th>
        <th>210</th>
        <th>240</th>
        <th>270</th>
        <th>300</th>
        <th>330</th>
        <th>360+</th>
        <th>Percent(%)</th>
        <th>Workflow associated with</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{ $item->name }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->total, 3) : $item->total }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->current, 3) : $item->current }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_30, 3) : $item->bucket_30 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_60, 3) : $item->bucket_60 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_90, 3) : $item->bucket_90 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_120, 3) : $item->bucket_120 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_150, 3) : $item->bucket_150 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_180, 3) : $item->bucket_180 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_210, 3) : $item->bucket_210 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_240, 3) : $item->bucket_240 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_270, 3) : $item->bucket_270 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_300, 3) : $item->bucket_300 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_330, 3) : $item->bucket_330 }}</td>
            <td>{{ $extension == 'csv' ? number_format($item->bucket_360, 3) : $item->bucket_360 }}</td>
            <td>{{ $item->total > 0 ? ($extension == 'csv' ? number_format($item->total*100/$item->totalSum, 3) : $item->total*100/$item->totalSum) : 0 }}</td>
            <td>{{ $item->type }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
