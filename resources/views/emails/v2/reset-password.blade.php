@component('mail::message')
Hey {{$user->first_name}} {{$user->last_name}}!

Set a new password for Workflows from [ARproactive.com!]({{env('APP_CLIENT_URL')}})

@component('mail::button', [
'url' => env('APP_CLIENT_URL').$url.'?token='.$token,
'color' => 'success'
])
Set your password
@endcomponent
If you've got any questions, or you didn't initiate this password reset, contact us at <a href="mailto:{{env('MAIL_FROM_ADDRESS')}}">{{env('MAIL_FROM_ADDRESS')}}</a>.
<br>
<br>
Thanks,<br>
The Team at {{config('app.name')}}
@endcomponent
{{--http://localhost:4200/auth/reset-pass?token=R5DfutsYEqRkg1MOO9x8gFrpVotgsMHSvr639XjHlUPvdwTKt55v2gN4nqH1--}}
