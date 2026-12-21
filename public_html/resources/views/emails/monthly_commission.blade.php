@component('mail::message')
<!-- # Summary of Incentive for the month of {{ $month }} , -->

Please find invoice attached (in PDF format) to this email. 
<a href="{{url('/visa_grant_karachi')}}">Karachi</a>
<a href="{{url('/visa_grant_lahore')}}">Lahore</a>
<a href="{{url('/visa_grant_isl')}}">Islamabad</a>

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent