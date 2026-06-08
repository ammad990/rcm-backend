@component('mail::mention')
    <div class="mention-title">
        <b>
            {{ $author->first_name }} {{ $author->last_name }} mentioned you in a note
        </b>
    </div>
    <br />
    <div class="mention-wrapper">
        <div class="mention-note">
            {!! $message !!}
        </div>
    </div>
    @component('mail::button', ['url' => $url.';'.$paramId.'='.$paramValue.';note_id='.$note->id.$paramAdd.';company_code'.'='.$company_code['external_id'], 'color' => 'green'])
        View mention
    @endcomponent
    <div class="mention-preference">
        This message was sent to <a href="mailto:{{ $toEmail }}">{{ $toEmail }}</a>
        because your preferences are set to receive notifications like this.
        You can change it in your <a href="{{ env('APP_CLIENT_URL').'/pages/users' }}">Users > notifications preferences</a> page.
        You are part of account: {{ $user->company->name }} id {{ $user->company->external_id }}.
    </div>
@endcomponent
