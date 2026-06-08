@component('mail::message')
    @if($user->first_name != 'System')
        {!! $emailTemplate->body !!}
    @endIf
    Customer name: {{$company->name}} (id {{$company->external_id}})
    <br/>
    @if($user->first_name != 'System')
        User: {{$user->first_name}} {{$user->last_name}}, {{ucfirst($user->roles()->first()->name)}}, {{$user->email}}, {{$user->phone}} (id {{$user->id}})
        @if(!$user->parent_users->isEmpty())
            <br/>
            Parent User: {{$user->parent_users->first()->first_name}} {{$user->parent_users->first()->last_name}}, {{$user->parent_users->first()->email}}, {{$user->parent_users->first()->phone}} (id {{$user->parent_users->first()->id}})
        @endif
    @else
        User: {{$user->first_name}}
    @endIf
    <br/>
    Topic: {{$data->topic}}
    <br/>
    Category: {{$data->category}}
    <br/>
    Details:
    <br/>
    {!! $data->details !!}
    <br/>
    Thanks,
    The {{ config('app.name') }} {{$emailTemplate->footer}}.
@endcomponent
