<x-mail::message>
    Thank you for registering! Your password is in this email

    Hello!

    Your login: {{ $user->email }}
    Your password: {{ $password }}

if you wish, you can change this data in the settings of your
<a href="{{ url('/profile') }}">Personal Account</a>

    Thanks,
    {{ config('app.name') }}
</x-mail::message>
