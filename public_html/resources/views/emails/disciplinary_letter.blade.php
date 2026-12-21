@component('mail::message')
# {{ $letterType }} &mdash; {{ $uname }}

Please find the {{ strtolower($letterType) }} for **{{ $uname }}** attached as a PDF, covering the registration-incentive evaluation period **{{ $period }}** (total registrations: {{ $summary['total_registrations'] }} / {{ $summary['minimum_required'] }} required).

Thank you,<br>
<b>{{ config('app.name') }}</b>
@endcomponent
