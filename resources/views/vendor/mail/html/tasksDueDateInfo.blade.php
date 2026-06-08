<table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="table-gray lightblue small">
    <head>
        <tr>
            <th width="30%" class="text-center">
                <p class="m-0 text-center">Assosiated With</p>
                <small class="sub">click to open</small>
            </th>
            @if(!$noWorkflows)
            <th width="25%" class="text-center">
                <p class="m-0 text-center">Workflow name</p>
                <small class="sub">click to open the Workflow</small>
            </th>
            @endif
            <th width="25%" class="text-center">
                <p class="m-0 text-center">Task name</p>
                <small class="sub">click to open the Task</small>
            </th>
            <th width="10%">
                <p class="m-0 text-center">Due date</p>
            </th>
            <th width="10%">
                <p class="m-0 text-center">AR ($)</p>
            </th>
        </tr>
    </head>
    <body>
        @foreach($tasks as $task)
            <tr>
                <td width="30%">
                    @if(in_array($task['association_label'], ['Resident', 'Balance', 'Bucket']) || Str::contains($task['association_label'], 'Bucket'))
                        [{{$task['resident_name']}}]({{config('app.client_url').'/pages/residents;id='.$task['resident_id']}})
                         {{$task['resident_id_from_import']}}
                    @else
                        @switch($task['association_label'])
                            @case('Payer')
                                {{$task['payer'] ?? '-'}}
                                @break
                            @case('Payer Type')
                                {{$task['payer_type'] ?? '-'}}
                                @break
                            @case('Facility')
                                {{$task['facility'] ?? '-'}}
                                @break
                            @case('Employee')
                                {{$task['employee'] ?? '-'}}
                                @break
                            @case('Company')
                                {{$task['company']['name'] ?? '-'}}
                                @break
                        @endswitch
                    @endif
                    <small class="sub"> ({{$task['association_label'] ?? '-'}})</small>
                </td>
                @if(!$noWorkflows)
                <td width="25%">
                    @if(!isset($task['workflow']['name']))
                        <small class="sub">This task is not associated with a workflow.</small>
                    @else
                        [{{$task['workflow']['name']}}]({{$task['workflow_url']}})
                        <small class="sub">{{$task['order'] ?? 0}} of {{$task['max_order'] ?? 0}}</small>
                    @endif
                </td>
                @endif
                <td width="25%">
                    [{{$task['task_name']}}]({{$task['task_url']}})
                </td>
                <td width="10%" class="text-right">
                    {{$task['task_due_date']}}
                </td>
                <td width="10%" class="text-right">
                    {{$task['balance_total'] == '-' ? '-' : '$'.number_format($task['balance_total'], 2) }}
                </td>
            </tr>
        @endforeach
    </body>
</table>
