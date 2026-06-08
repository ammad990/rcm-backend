<table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="table-gray">
    <head>
        <tr>
            <th width="40%">
                Workflow
            </th>
            <th width="40%">
                Resident
            </th>
            <th width="20%">
                AR ($)
            </th>
        </tr>
    </head>
    <body>
        @foreach($workflows as $workflow)
            <tr>
                <td width="40%">
                    {{$workflow['workflow_name']}}
                </td>
                <td width="40%">
                    [{{$workflow['resident_name']}}]({{env('APP_CLIENT_URL').'/pages/residents/'.$workflow['resident_id']}}) {{$workflow['resident_id_from_import']}}
                </td>
                <td width="20%" class="text-center">
                    {{$workflow['balance_total'] == '-' ? '-' : number_format($workflow['balance_total'], 2)}}
                </td>
            </tr>
        @endforeach
    </body>
</table>
