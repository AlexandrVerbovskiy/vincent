<x-mail::message>
    Hello {{ $user->first_name }} {{ $user->last_name }}!

    Thank you for signing up for ADA (AusWaste Digital Assistant). To verify your email address and activate your account, please click the link below:
<x-mail::button :url="url('/users/email/approve?token=' . $token)">
    Verify Email Address
</x-mail::button>

    Once you've verified your email, you'll be all set to start using our services.

    If you didn't request this registration, please ignore this email.

    Best regards,
    {{ config('app.name') }}
</x-mail::message>
