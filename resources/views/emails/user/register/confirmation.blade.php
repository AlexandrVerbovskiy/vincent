<x-mail::message>
    New user has been registered

    User name: {{ $user->first_name . ' ' . $user->last_name }}
    User email: {{ $user->email }}

@if($user->role)
    Choosen role: {{ $user->role->title }}
@endif

    If you want approved it press button
<span style="color: red;"> or ignore this message</span>

<x-mail::button :url="$url">
    Approve
</x-mail::button>

</x-mail::message>
