@component('mail::message')

Hello {{$name}},<br> 
Thank you for reviewing and accepting the student consent form. Please find an attached copy of the document for your records.


Best Regards,<br>
<b>{{ config('app.name') }}</b>
@endcomponent