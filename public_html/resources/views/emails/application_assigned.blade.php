@component('mail::message')
# Dear {{$operationManagerName}},

There is a new application task assigned to you.

@component('mail::table')
| | |
| -------------- | ------------------------|
| First Name | {{ $enquiry->first_name }} |
| Last Name | {{ $enquiry->last_name }} |
| Email | {{ $enquiry->email }} |
| Mobile | {{ $enquiry->mobile_number }} |
| Study Destination | {{ $enquiry->study_destination }} |
| Last Qualification | {{ $enquiry->last_qualification }} |
| Year Completioin | {{ $enquiry->year_completion }}|
| Have you done IELTS? | {{ $enquiry->is_done_ielts }}|
| Sponsor | {{ $enquiry->study_sponsor }}|
| Location | {{ $enquiry->location }}|
| DateTime | {{ $enquiry->created_at }}|
@endcomponent

@component('mail::button', ['url' => url('admin/enquiry/application/'.$enquiry->id.'?leftPath=applications/'.$enquiry->id.'&leftDisk=public'), 'color' => 'primary'])
View Lead
@endcomponent
@endcomponent
