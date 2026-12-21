@component('mail::message')
## New Inquiry
@component('mail::table')
|  | |
| -------------- | ------------------------|
| First Name | {{ $data['first_name'] }} |
| Last Name | {{ $data['last_name'] }} |
| Email | {{ $data['email'] }} |
| Mobile | {{ $data['dialCode']}}{{ $data['mobile_number'] }} |
| Preferred Study Destination | {{ $data['study_destination'] }} |
| Nearest HS Office | {{ $data['hs_office'] }} |
| Link | {{ $data['page'] }}|
@endcomponent

@endcomponent
