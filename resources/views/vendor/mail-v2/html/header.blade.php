<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if (trim($slot) === 'AR Proactive')
<img src="{{asset('img/ARPWorkflowAutomationLogo.png')}}" class="logo" alt="AR Proactive Logo">
@else
{{ $slot }}
@endif
</a>
</td>
</tr>
