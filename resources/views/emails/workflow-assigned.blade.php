@component('mail::message')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got a **new Task in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}})** that was assigned to you:
    <br/>
    <p class="separator-line">&nbsp;</p>
    **{{$workflow->name}}**
    <br/>
    **[{{ucwords(strtolower($resident->first_name))}}, {{ucwords(strtolower($resident->last_name))}}]({{env('APP_CLIENT_URL').'/pages/residents/'.$resident->id}}) {{$resident->resident_id}}**
    <span class="font-size-small text-gray">
        ⋅{{$resident->facility->name}} @if($resident->facility->code)({{$resident->facility->code}})@endif
        @if($owner->parent_users->isNotEmpty())⋅{{$resident->company->name}} ({{$resident->company->external_id}})@endif
    </span>
    @if($balance)
        <br/>payer: ***{{$payer->desc}}***     AR: ***${{number_format($balance->total, 3)}}***
    @endIf
    <br/>
    <br/>
    <div class="table-gray">
        @component('mail::tasksInfo', ['tasks' => $tasksData])
        @endcomponent
    </div>
    <br/>
    <div class="text-center"><b>To get started</b></div>
    @component('mail::buttonsRow', [
         'buttonFirstUrl' => env('APP_CLIENT_URL').'/pages/inbox',
         'buttonFirstName' => 'My Inbox',
         'buttonSecondUrl' => env('APP_CLIENT_URL').'/pages/residents;id='.$resident->id,
         'buttonSecondName' => 'Resident Details for '.$resident->first_name.', '.$resident->last_name.' '.$resident->resident_id,
         'color' => 'green'])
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
