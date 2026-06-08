<table>
    <thead>
        <tr>
            <th style="font-weight: bold; font-size: 14px; height: 20px">Completed Tasks (count) ({{$exported_at}} CST)</th>
            <th></th>
            <th></th>
            <th></th>
            <th><a href="http://www.arproactive.com">Powered by {{env('POWERED_BY')}} Workflows Automation</a></th>
            <th></th>
        </tr>
        <tr>
            <th>Facility selected: {{$facilities}}</th>
        </tr>
        <tr></tr>
        <tr>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px"></th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 20px">Total Completed</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center;">This {{$filters['period']}}</th>
            @for($i = 1; $i < 12; $i++)
                <th style="background-color: #edf1f7; font-weight: bold; text-align: center;">
                    {{$i}} {{!array_key_exists('period', $filters) ? 'week' : ($filters['period'] == 'month' ? 'mo' : $filters['period'])}} ago
                </th>
            @endfor
        </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{$item->first_name}}, {{$item->last_name}}</td>
            <td>{{$item->count_tasks->total}}</td>
            @for($i = 0; $i < 12; $i++)
                <td style="width: 15px">{{ $item->count_tasks->{'period_'.$i} }}</td>
            @endfor
        </tr>
    @endforeach
    <tr>
        <td style="font-weight: bold">Total</td>
        <td>{{$data->sum('count_tasks.total')}}</td>
        @for($i = 0; $i < 12; $i++)
            <td>{{$data->sum('count_tasks.period_'.$i)}}</td>
        @endfor
    </tr>
    </tbody>
</table>
