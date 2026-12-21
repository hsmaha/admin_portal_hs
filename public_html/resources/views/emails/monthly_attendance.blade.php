@component('mail::message')
<p>Dear {{ $user->name }},</p>
<p>Please find attached your attendance report for {{ $month }}.</p>

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent

 