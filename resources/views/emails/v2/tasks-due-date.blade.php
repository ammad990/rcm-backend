@component('mail::message-width')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got Tasks in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}}) that **are due {{$textCountDays}}** @if($owner->parent_users->isNotEmpty()) for {{$owner->company->name}} ({{$owner->company->external_id}})@endif. This is a friendly reminder!
    <br/>
    <p class="separator-line">&nbsp;</p>
    <div class="table-gray">
        @component('mail::tasksDueDateInfo', ['tasks' => $tasksData, 'noWorkflows' => $noWorkflows])
        @endcomponent
    </div>
    <br/>
    <br/>
    <div class="text-center"><b>To knock'em out:</b></div>
    @component('mail::button', ['url' => env('APP_CLIENT_URL').'/pages/inbox', 'color' => 'green'])
        My Inbox
    @endcomponent
    <p class="separator-line">&nbsp;</p>
    <br/>
    <b>For general questions contact {{$emailTemplate->from_email}}</b>
    <br/><br/>
    <b>Thanks,</b>
    <br/>
    <b>The Team at {{config('app.name')}}</b>
@endcomponent
