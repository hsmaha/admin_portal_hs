@component('mail::message')
# Summary of Visa Incentive for the month of {{ $month }} ,

Please find invoice attached (in PDF format) to this email. 

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
