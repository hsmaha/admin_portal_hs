@component('mail::message')
<!-- # Summary of Incentive for the month of {{ $month }} , -->

Condirional Approved Visa Commission of {{ $month }} ,

Please find invoice attached (in PDF format) to this email. 

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent