@component('mail::message')

Hello {{$name}},<br> 
Kindly find the attached Salary Slip of {{ $month }} (in PDF format), to this email.

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent