@component('mail::message')
# Dear  {{ $enquiry->first_name }} {{ $enquiry->last_name }},

Please find your invoice attached (in PDF format) to this email. 

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
