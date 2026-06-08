@component('mail::message')
    **Hey {{$owner->first_name}},**
    <br/>
    You've got **new Task(s) in your [Inbox]({{env('APP_CLIENT_URL').'/pages/inbox'}})** that was assigned to you **in these Workflows @if($owner->parent_users->isNotEmpty()) at {{$owner->company->name}} ({{$owner->company->external_id}})@endif:**
    <br/>
    <p class="separator-line">&nbsp;</p>
    <div class="table-gray">
        @component('mail::workflowsInfo', ['workflows' => $workflowsData])
        @endcomponent
    </div>
    <br/>
    <div class="text-center"><b>To get started, click the Resident link above, or go to:</b></div>
    @component('mail::buttonsRow', [
         'buttonFirstUrl' => env('APP_CLIENT_URL').'/pages/inbox',
         'buttonFirstName' => 'My Inbox',
         'buttonSecondUrl' => env('APP_CLIENT_URL').'/pages/workflows',
         'buttonSecondName' => 'Workflows',
         'color' => 'green'])
    @endcomponent
    <p class="separator-line">&nbsp;</p>
    <br/>
    <b>For general questions contact {{$emailTemplate->from_email}}</b>
    <br/><br/>
    <b>Thanks,</b>
    <br/>
    <b>The Team at {{config('app.name')}}</b>
@endcomponent
