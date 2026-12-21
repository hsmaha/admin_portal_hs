@component('mail::message')
## Student Fees Received

Amount: PKR {{number_format($amount)}}

## Student Details
@component('mail::table')
| | |
| -------------- | ------------------------|
| First Name | {{ $enquiry->first_name }} |
| Last Name | {{ $enquiry->last_name }} |
| Email | {{ $enquiry->email }} |
| Mobile | {{ $enquiry->mobile_number }} |
| Counselor | {{ $counselorName }} |
| Received By | {{ $receivedByName }} |
| Bank | {{ $bankName ?? '-' }} |
| Date | {{date('Y-m-d') }} |
@endcomponent

@component('mail::button', ['url' => url('admin/enquiry/'.$enquiry->id.'?leftPath=applications/'.$enquiry->id.'&leftDisk=public'), 'color' => 'primary'])
View Complete Details
@endcomponent
@endcomponent
 