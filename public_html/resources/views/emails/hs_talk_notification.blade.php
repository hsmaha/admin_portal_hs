@component('mail::message')

@if($type == "HSTALK")
You have received a message on HS Talk
@else
You have received a message on HS Application Status
@endif

# Message
{{ $message }}

@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent