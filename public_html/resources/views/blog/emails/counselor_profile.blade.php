@component('mail::message')
# Dear  {{ $enquiry->first_name }} {{ $enquiry->last_name }},

We have recieved your details, Your lead is now assigned to the counselor, below is the counselor details.

@component('mail::table')
| | |
| -------------- | ------------------------|
| Name | {{ $counselor->name }} |
| Email | {{ $counselor->email }} |
| Mobile | {{ $counselor->hs_mobile }} |
| Designation | {{ $counselor->designation }} |
@endcomponent

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent

