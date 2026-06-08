<table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="table-gray">
    <head>
        <tr>
            <th width="50%">
                Task
            </th>
            <th width="25%">
                Owner
            </th>
            <th width="25%">
                Due date
            </th>
        </tr>
    </head>
    <body>
        @foreach($tasks as $task)
            <tr>
                <td width="50%">
                    {{$task['name']}}
                </td>
                <td width="25%">
                    {{$task['owner'] ? $task['owner'] : '-'}}
                </td>
                <td width="25%" class="text-center">
                    {{$task['due_date']}}
                </td>
            </tr>
        @endforeach
    </body>
</table>
