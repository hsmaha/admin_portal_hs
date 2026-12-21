@component('mail::message')
#Incentive Claim for the month of July-August 2026 ,

Please click on button to show details of students. <br>
@component('mail::button', ['url' => 'https://hsconsultants.net/monthly_inc_link', 'color' => 'green'])Incentive Link
@endcomponent
    

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
 