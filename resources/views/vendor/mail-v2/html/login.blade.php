<table class="login" align="center" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<thead>
<tr>
<th colspan="2">
<h2 class="main-title">Log in</h2>
</th>
</tr>
</thead>
<tbody>
<tr>
<td style="vertical-align: top" width="30px"><img src="{{ asset('/email/icons/home.png')  }}" width="24px"
alt=""></td>
<td><b>Website</b>
<p class="mt-4px"><a class="no-underline" href="{{env('POWERED_BY')}}">{{env('POWERED_BY')}}</a> > Login >
AR Workflow Automation</p></td>
</tr>
<tr>
<td style="vertical-align: top"><img src="{{ asset('/email/icons/user.png')  }}" width="24px" alt=""></td>
<td><b>Username</b>
<p class="mt-4px"><a class="no-underline" href="mailto:username@arproactive.com">{{$user->email}}</a></p>
</td>
</tr>
<tr>
<td style="vertical-align: top"><img src="{{ asset('/email/icons/lock.png')  }}" width="24px" alt=""></td>
<td><b>Password</b>
@if($password && $token)
<p class="mt-4px">{{$password}} or <a href="{{env('APP_CLIENT_URL').$url.'?token='.$token}}"
class="no-underline">set your own password</a></p>
@else
<p class="mt-4px">Use your regular, existing password.</p>
@endif
</td>
</tr>
<tr>
<td colspan="2" style="padding-bottom: 3rem"><a href="{{ env('APP_CLIENT_URL').'/auth/login' }}"
class="button button-green" style="text-align: center">Log
in</a></td>
</tr>

</tbody>
</table>
