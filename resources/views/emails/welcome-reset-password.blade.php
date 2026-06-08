@component('mail::message')<br>
<h1 style="display: flex" class="color-black">Welcome to AR Proactive! <span style="padding-left:20px"><img src="{{ URL::to('/') }}/img/Welcome.png" alt="Welcome"></span> </h1>

Hey {{ucfirst($user->first_name)}}!

We built AR Workflow Automation to help teams work together on a whole new level.  We tried lots of tools over the years.
And none of them solved the problem of connecting our AR, operations and business processes.  But the
Workflows platform connects them together.

So, here is your login to Workflows from <a class="link" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>!
<p class="separator-line">&nbsp;</p>
<table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="font-size-16 border-bottom-white-10">
    <body>
        <tr>
            <td width="20%" class="font-bold">Login</td>
            <td width="7%" ><img width="24px" height="24px" src="{{ URL::to('/') }}/img/home.png" class="img-contain" alt="Welcome"></td>
            <td width="15%" >Website</td>
            <td width="58%">
                <div class="margin-0 font-size-16 font-bold"><a class="link " href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>> Login > Workflows</div>
            </td>
        </tr>
        <tr>
            <td width="20%"></td>
            <td width="7%"><img width="24px" height="24px" src="{{ URL::to('/') }}/img/user.png" class="img-contain" alt="Welcome"></td>
            <td width="15%">Username</td>
            <td width="58%">
               <div class="margin-0 font-size-16 text-black font-bold">{{$user->email}}</div>
            </td>
        </tr>
        <tr>
            <td width="20%"></td>
            <td width="7%"><img width="24px" height="24px" src="{{ URL::to('/') }}/img/key.png" class="img-contain" alt="Welcome"></td>
            <td width="15%">Password</td>
            <td width="58%">
                <div><span class="margin-0 font-size-16 font-bold">{{$password}}</span><span>&nbsp;--</span>or<span>--&nbsp;</span> <a class="link font-bold" href="{{env('APP_CLIENT_URL').$url.'?token='.$token}}">set your own password</a></div>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="27%"></td>
            <td colspan="2" width="73%">
                    @component('mail::buttonsRowLeft', [
                        'buttonFirstUrl' => env('APP_CLIENT_URL').'/auth/login',
                        'buttonFirstName' => 'Login',

                        'buttonSecondUrl' => env('APP_CLIENT_URL').$url.'?token='.$token,
                        'buttonSecondName' => 'Set your own password',

                        'color' => 'green'
                    ])@endcomponent
            </td>
        </tr>
    </body>
</table>
<p class="separator-line">&nbsp;</p>
<table border="0" width="100%" cellpadding="0" cellspacing="0" role="presentation" class="table-gray font-size-16 border-bottom-white-10">
    <body>
        <tr>
            <td width="20%" class="font-bold">Get training</td>
            <td width="7%"><img width="24px" height="24px" src="{{ URL::to('/') }}/img/camera.png" class="img-contain" alt="Welcome"></td>
            <td width="73%">
                <a class="link " href="https://docs.google.com/presentation/d/1mRQ9x_SqWT08BlL8C0FaEuRJSJ0l8j0aXy_zgRwbolA/edit#slide=id.g35ed75ccf_033">Training video watch here</a>
            </td>
        </tr>
        <tr>
            <td width="20%"></td>
            <td width="7%"><img width="24px" height="24px" src="{{ URL::to('/') }}/img/file.png" class="img-contain" alt="Welcome"></td>
            <td width="73%">
                <a class="link" href="https://docs.google.com/presentation/d/1mRQ9x_SqWT08BlL8C0FaEuRJSJ0l8j0aXy_zgRwbolA/edit#slide=id.g35ed75ccf_033">Overview slides</a>
            </td>
        </tr>
        <tr>
            <td width="20%"></td>
            <td width="7%"><img width="24px" height="24px" src="{{ URL::to('/') }}/img/file.png" class="img-contain" alt="Welcome"></td>
            <td width="73%">
                <a class="link " href="https://docs.google.com/presentation/d/1TBWnGhI2ZdqbAWHqO9Yifa6jUkvdf_Kbo2gLmBUzZms/edit#slide=id.g35ed75ccf_033">In Detail slides</a>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="27%"></td>
            <td width="73%">Tip: after you login, access the training by clicking the        Support button.</td>
        </tr>
    </body>
</table>
<p class="separator-line">&nbsp;</p>
If you've got any questions, contact us at <a href = "mailto: workflows@arproactive.com">workflows@arproactive.com</a>.

We are excited to get you started - and get your AR work flowing!
<br>
<br>
Thanks,<br>
The Team at {{config('app.name')}}

<p class="sub">
    (You're receiving this email because you, or somebody at your company, {{$user->company->name}}  signed you up for AR Workflows Automation from <a class="link font-size-small" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a>)
</p>
<br>__
@endcomponent
{{--http://localhost:4200/auth/reset-pass?token=R5DfutsYEqRkg1MOO9x8gFrpVotgsMHSvr639XjHlUPvdwTKt55v2gN4nqH1--}}
