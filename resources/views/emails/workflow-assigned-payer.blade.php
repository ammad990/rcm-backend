@component('mail::message')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got a **new Task in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}})** that was assigned to you:
    <br/>
    <p class="separator-line">&nbsp;</p>
    **{{$workflow->name}}**
    <br/>
    <span class="font-size-small text-gray">
        {{$resident->facility->name}} @if($resident->facility->code)({{$resident->facility->code}})@endif
        @if($owner->parent_users->isNotEmpty())⋅{{$resident->company->name}} ({{$resident->company->external_id}})@endif
    </span>
    @if($balance)
        <br/>payer: ***{{$payer->desc}}***
    @endIf
    <br/>
    <br/>
    <div class="table-gray">
        @component('mail::tasksInfo', ['tasks' => $tasksData])
        @endcomponent
    </div>
    <br/>
    <div class="text-center"><b>To get started</b></div>
    @component('mail::button', [
        'url' => env('APP_CLIENT_URL').'/pages/inbox',
        'color' => 'green'
    ])
        My Inbox
    @endcomponent
    <p class="separator-line">&nbsp;</p>
    <b>Questions about this Workflow?</b><br>
    This Workflow was originally created by: {{$authUser->first_name}} {{$authUser->last_name}} ({{$authUser->email}}<br>
    <br/>
    <b>For general questions contact {{$emailTemplate->from_email}}</b>
    <br/><br/>
    <b>Thanks,</b>
    <br/>
    <b>The Team at {{config('app.name')}}</b>
@endcomponent
