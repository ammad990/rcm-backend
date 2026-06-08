<table class="table-no-lines" border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation">
    <tr>
        <td width="40%">
            Task name
        </td>
        <td width="60%">
            <b>{{$taskName}}</b>
            <br>
            @if($workflow)
                {{$workflow}}
            @endIf
        </td>
    </tr>
    <tr>
        <td width="40%">
            Task description
        </td>
        <td width="60%">
            <b>{!! $taskDescription !!}</b>
        </td>
    </tr>
    <tr>
        <td width="40%">
            Due date
        </td>
        <td width="60%">
            <b>{{$dueDate}}</b>
        </td>
    </tr>
</table>
