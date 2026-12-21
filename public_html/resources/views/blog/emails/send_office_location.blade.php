@component('mail::message')
# Dear {{ $enquiry->first_name }} {{ $enquiry->last_name }},

Thank you for contacting HS Consultants, on your request below are the address and office timings.

Our office timing is 10:30 AM to 7:00 PM. To avoid waiting or lock-down restriction we recommend book your appointment
before visiting. You can even confirm your information on our 24/7 activate WhatsApp 0300 0342925.

Office Address: {{$location->address}}

Google Map Pin: [Click Here]({{$location->google_map_link}} "HS Consultants (Pvt) Ltd.")

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
