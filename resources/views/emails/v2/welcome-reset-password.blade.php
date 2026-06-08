@component('mail::message')

<h1 style="text-align: center">Welcome to the Workflow!</h1>
<br>

<strong>Hey {{ucfirst($user->first_name)}}!</strong> <br>

We built AR Workflow Automation to help teams work together on a whole new level. <br>

We tried lots of tools over the years. And none of them solved the problem of connecting our AR, operations and
business processes.
<br>
But the Workflows platform connects them together. <br> <br>
So, here is your login to Workflows from <a href="{{env('POWERED_BY')}}">ARproactive.com</a>!
<br> <br>

@component('mail::login',['token'=>$token, 'password'=>$password, 'user'=>$user, 'url' => $url])

@endcomponent

@component('mail::training', ['user' => $user])

@endcomponent

@endcomponent
