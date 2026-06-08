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
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Date created</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Date completed (when it was marked Done or Not Needed)</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Time taken to complete the Task (in days)</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">User name</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Task name</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Workflow name</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Status of the task</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Visible in the task inbox (not archived)</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">Date updated</th>
            <th style="background-color: #edf1f7; font-weight: bold; text-align: center; width: 30px">ID</th>
        </tr>
    </thead>
    <tbody>
    @foreach($data as $item)
        <tr>
            <td>{{substr($item->tasks_created_at, 0, 10)}}</td>
            <td>{{substr($item->log_created_at, 0, 10)}}</td>
            <td>{{$item->time_taken}}</td>
            <td>{{$item->first_name}}, {{$item->last_name}}</td>
            <td>{{$item->task_name}}</td>
            <td>{{$item->workflows_name}}</td>
            <td>{{$item->task_statuses_name}}</td>
            <td>{{$item->state ==1 ? 'yes' : 'no'}}</td>
            <td>{{substr($item->tasks_updated_at, 0, 10)}}</td>
            <td>{{$item->task_id}}</td>
        </tr>
    @endforeach
    </tbody>
</table>
