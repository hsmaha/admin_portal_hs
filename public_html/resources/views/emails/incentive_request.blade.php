@component('mail::message')
## Incentive request by {{ $counselorName }}.

Amount: PKR 10000
Incentive Type: Student Incentive

## Student Details
@component('mail::table')
| | |
| -------------- | ------------------------|
| First Name | {{ $enquiry->first_name }} |
| Last Name | {{ $enquiry->last_name }} |
| Email | {{ $enquiry->email }} |
| Mobile | {{ $enquiry->mobile_number }} |
| Counselor | {{ $counselorName }} |
| Date | {{date('Y-m-d') }} |
@endcomponent

@component('mail::button', ['url' => url('admin/enquiry/'.$enquiry->id.'?leftPath=applications/'.$enquiry->id.'&leftDisk=public'), 'color' => 'primary'])
View Complete Details
@endcomponent
@endcomponent
