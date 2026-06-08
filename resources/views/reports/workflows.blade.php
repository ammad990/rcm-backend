@php
    $hasBucket =  $data && isset($data[0]) && $data[0]['is_bucket'];
@endphp
<table>
    <thead>
    <tr>
        <th style="font-weight: bold; font-size: 18px; height: 30px">Workflow - {{ $filters['workflow_name'] }}</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th><a href="http://www.arproactive.com">Powered by {{env('POWERED_BY')}} Workflows Automation</a></th>
        <th></th>
    </tr>
    <tr>
        <th style="font-size: 14px; height: 20px">Downloaded: {{$exported_at}} CST</th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th></th>
        <th><i>Tip: Hover over cells to see Task Notes, Assigned to, and How to.
            Click the Task status to open the Task.
            Searchable notes appear at the far right of this sheet.</i></th>
    </tr>
    <tr></tr>
    <tr>
        @if (in_array('employee', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Employee</th> @endif
        @if (in_array('company', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Company</th> @endif
        @if (in_array('facility', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Facility</th> @endif
        @if (in_array('resident', $filters['columnSettings']))
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Patient</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">ID</th>
        @endif
        @if (in_array('payer_name', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Payer Name</th> @endif
        @if (in_array('payer_type', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Payer Type</th> @endif
        @if (in_array('detail', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 15px">Workflow detail</th> @endif
        @if (in_array('due_date', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 25px">Due date</th> @endif
        @if (in_array('total', $filters['columnSettings'])) <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 25px">
                @if($hasBucket)
                    Bucket Amount
                    @else
                    AR Amount ($)
                @endif
        </th> @endif
        @if($hasBucket)<th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 25px">Bucket</th>
        <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 25px">Bucket date</th>
         @endif
        @if(isset($data[0]['tasks']))
            @foreach($data[0]['tasks'] as $task)
                <th style="background-color: #edf1f7; font-weight: bold; width: 250px">{{ (strlen($task['name']) <= 25) ? $task['name'] : (substr($task['name'], 0, 25)."...") }}<br /><span style="color: blue">Task {{ $loop->index + 1 }} of {{ count($data[0]['tasks']) }}</span></th>
            @endforeach
        @endif

        @php
            $maxNotes = 0;
        @endphp
        @foreach($data as $item)
            @if (($item['notes']) && (count($item['notes']) > $maxNotes))
                @php
                    $maxNotes = count($item['notes']);
                @endphp
            @endif
        @endforeach
        @for($i = 1; $i <= $maxNotes; $i++)
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 300px">Note{{$i}}</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 120px">Note{{$i}} author</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 80px">Note{{$i}} type</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 120px">Note{{$i}} date</th>
        @endfor
    </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            @if (in_array('employee', $filters['columnSettings'])) <td>{{$item['employee']}}</td> @endif
            @if (in_array('company', $filters['columnSettings'])) <td>{{$item['company']}}</td> @endif
            @if (in_array('facility', $filters['columnSettings'])) <td>{{$item['facility']['name']}}</td> @endif
            @if (in_array('resident', $filters['columnSettings']))
                <td style="font-weight: bold">{{ $item['resident']['last_name'] }}, {{ $item['resident']['first_name'] }}</td>
                <td style="font-weight: bold">{{ $item['resident']['import_resident_id'] }}</td>
            @endif
            @if (in_array('payer_name', $filters['columnSettings'])) <td>{{ $item['payer_name'] }}</td> @endif
            @if (in_array('payer_type', $filters['columnSettings'])) <td>{{ $item['payer_type'] }}</td> @endif
            @if (in_array('detail', $filters['columnSettings'])) <td>{{ $item['description'] }}</td> @endif
            @if (in_array('due_date', $filters['columnSettings']))
                <td style="text-align: right;" data-format="M/D/YYYY">
                    @if($item['due_date'])
                        {{Util::convertStrToExcelDate($item['due_date'])}}
                    @endif
                </td>
            @endif
            @if (in_array('total', $filters['columnSettings'])) <td style="text-align: right; font-weight: bold;">{{ $item['balance'] ? $item['balance']['total'] : 0  }}</td> @endif
            @if($hasBucket)
            <td style="text-align: right;">
                {{$item['balance']['bucket_info']}}
            </td>
            <td style="text-align: right;">
                 {{$item['balance']['bucket_date_csv']}}
            </td>
            @endif
            @foreach($item['tasks'] as $task)
                @php
                    $taskColor = null;
                    if($task['status']) {
                    $taskColor = $taskStatuses[$task['status']]['color'];
                    if ($task['owner_id'] !== Auth::user()->id) {
                        $rgb['r'] = 255 - (255 - hexdec(substr($taskColor, 1, 2))) * 0.12;
                        $rgb['g'] = 255 - (255 - hexdec(substr($taskColor, 3, 2))) * 0.12;
                        $rgb['b'] = 255 - (255 - hexdec(substr($taskColor, 5, 2))) * 0.12;
                        $taskColor = '#'.dechex($rgb['r']).dechex($rgb['g']).dechex($rgb['b']);
                    }
                }
                @endphp
                @if(isset($task['is_deleted']) && $task['is_deleted'])
                    <td>Task was deleted</td>
                @else
                    <td style="background-color: {{ $taskColor ? $taskColor: '' }}; color: #2a61bb; text-align: center; font-weight: bold;">{{ $task['status'] && $taskStatuses[$task['status']] ? strtoupper($taskStatuses[$task['status']]['name']) : ''  }}</td>
                @endif
            @endforeach
            @if (($item['notes']) && (count($item['notes']) > 0))
                @foreach ($item['notes'] as $note)
                    <td>{{Util::remove_tags($note['message'])}}</td>
                    <td>{{$note['created_by']}}</td>
                    <td>{{Util::getNoteTypeWorkflows($note['type'])}}</td>
                    <td data-format="M/D/YYYY">{{$note['created_at'] ? Util::convertCarbonToExcelDate($note['created_at'], $timezone) : ''}}</td>
                @endforeach
            @endIf
        </tr>
    @endforeach
    </tbody>
</table>
