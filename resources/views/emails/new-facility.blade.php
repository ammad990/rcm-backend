@component('mail::message')
    **Hey {{$user ?  $user->first_name : ''}},**
    <br/>
    New Facility **{{$facility->name}} ({{$facility->code}})** was created in your company {{$facility->company->name}}
    <br/>
    <p class="separator-line">&nbsp;</p>
    <br/>
    @if($user)
        <b>For general questions contact {{$emailTemplate->from_email}}</b>
        <br/>
    @endIf
    <b>Thanks,</b>
    <br/>
    <b>{{$emailTemplate->footer}} {{config('app.name')}}</b>
    <br>
    <br>
    <br>
@endcomponent
