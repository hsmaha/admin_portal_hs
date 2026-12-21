@component('mail::message')
Dear {{$name}},

Your leave request has been received and is pending review.

You will be notified once a decision has been made.

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
 