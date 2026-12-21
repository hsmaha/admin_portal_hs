@component('mail::message')
 # Summary of Social Media Audit {{ $month }} ,

Please find invoice attached (in PDF format) to this email. 

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent