@component('mail::message')
# Login Notification ,

A user login has been detected after office hours.

## User Details
@component('mail::table')
| | |
| -------------- | ------------------------|
| Name | {{ $user->name }} |
| Email | {{ $user->email }} |
| Mobile | {{ $user->mobile_number }} |
| IP | {{ request()->ip() }} |
| Date Time | {{ date('Y-m-d H:i:s A') }} |
@endcomponent

<br/>

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
