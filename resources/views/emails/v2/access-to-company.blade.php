@component('mail::message')

<h1 style="text-align: center">Welcome to the Workflow!</h1>
<br>

<strong>Hey {{ucfirst($user->first_name)}}!</strong> <br>

You now have access to <b>{{ $company->name }}</b> (id {{ $company->external_id }})
in AR Workflow Automation!

This is <b>in addition</b> to the other companies that you can already access.

When you log in, <b>you will be able to select which company you want</b> to see.
<br> <br>

@component('mail::login',['token'=>'', 'password'=>'', 'user'=>$user, 'url' => ''])

@endcomponent

@component('mail::training', ['user' => $user, 'company' => $company])

@endcomponent

@endcomponent
