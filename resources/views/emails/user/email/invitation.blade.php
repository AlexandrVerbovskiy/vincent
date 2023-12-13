<x-mail::message>
Hello it`s letter for invitation to ADA (AusWaste Digital Assistant)

for your {{ $user->email }}

<x-mail::button :url="$link">
click here
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
