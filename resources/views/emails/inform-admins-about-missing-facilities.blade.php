@component('mail::message')
<h1>Facility Deactivation Notice</h1>

<p>Hi {{ $company->name }} Admins,</p>
<p>
 We wanted to let you know that we've temporarily deactivated the following facility(s) in AR Proactive:
</p>

<ul>
@foreach($facilityNames as $facility)
<li><b>{{ $facility }}</b></li>
@endforeach
</ul>

<p><b>Why this happened:</b></p>
<p>
  We didn't see this facility in the latest AR Aging file we downloaded from
  <a href="{{ $softwareUrl }}">{{ $softwareName }}</a>
  (<a href="{{ $fileUrl }}">view the file here</a>). To keep your AR data safe, AR Proactive hides any facilities missing from that file—this prevents their AR data from being accidentally overwritten as $0.00.
</p>
<p><b>What might have caused this:</b></p>
<ol>
  <li>You removed our access from {{ $softwareName }} to this facility (on purpose).</li>
  <li style="margin-top:10px">{{ $softwareName }} had an issue and the facility didn't show up, even though we should still have access.</li>
</ol>
<p><b>What you should do:</b></p>
<ul>
  <li><b>If you removed our access intentionally:</b> No action needed! You're all set.</li>
  <li style="margin-top:10px"><b>If this wasn't intentional:</b></li>
  <div style="margin-left:10px; margin-top:10px;list-style-type:none;">
    <p>a. Log into {{ $softwareName }} and check if our username still has access to the facility.</p>
    <p>b. If we still have access, go to <a href="{{ $baseUrl }}/pages/settings">Settings</a> in AR Proactive and re-activate the facility.</p>
    <p>c. We'll try importing the AR Aging file again soon. If the facility is back in the file, everything will go back to normal.</p>
    <p>d. <b>If the facility is still missing on the next import:</b></p>
    <p>
      You'll get another email like this one. At that point, we recommend running the AR Aging report in {{ $softwareName }} manually to troubleshoot, or reaching out to {{ $softwareName }} support for help.
    </p>
  </div>
</ul>
<p>Thanks for helping keep everything running smoothly!</p>
@endcomponent
