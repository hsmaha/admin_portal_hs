@component('mail::message')
# Dear dragon boat paddler,

Thank you for registering for the upcoming {{date('Y')}} Qatar Winter Dragon Boat Festival. Please take a
moment to complete the event waiver form below:



Yours in sport,<br>
{{ config('app.name') }}
@endcomponent
