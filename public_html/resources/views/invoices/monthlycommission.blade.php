@php
// print_r($enquiries);
@endphp
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>A simple, clean, and responsive HTML invoice template</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
    <style>
body { margin: 0px; }
html { margin: 0px}
        .invoice-box {
            /* max-width: 800px; */
            margin: auto;
            padding: 10px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, .15);
            font-size: 16px;
            line-height: 24px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }

        .invoice-box table {
            width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .invoice-box table td {
            padding: 5px;
            vertical-align: top;
        }

        .invoice-box table tr.top table td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .invoice-box table tr.information table td {
            padding-bottom: 40px;
        }

        .invoice-box table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .invoice-box table tr.details td {
            padding-bottom: 20px;
        }

        .invoice-box table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .invoice-box table tr.item.last td {
            border-bottom: none;
        }

        .invoice-box table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        thead th {
            font-size: 11px;
        }
        tbody td {
            font-size: 11px;
        }
        .float-right{
            float:right;
        }

    </style>
</head>

<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top" >
                <td >
                    <table>
                        <tr>
                            <td class="title" style="width: 65%;">
                                <img src="{{ asset('assets/images/hs-logo-50.png') }}"
                                    style="width:100%; max-width:200px;">
                            </td>
                            <td colspan="3">
                                <div style="border:solid 1px red;padding: 10px;font-size: 15px;">
                                     Created Date: {{ date('F d, Y') }}<br>
                                     <!-- Counselor: <br> -->
                                     Incentive Month: {{ date('F') }}<br>
                                </div>
                             </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        <p class="text-left">Registrations</p>
        <table class="table-bordered table table-data">
            <thead>
                <tr>
                <th>HS ID</th>
                <th>Visa Grant Date</th>
                <th>Date of Birth</th>
                <th>University ID</th>
                <th>Student Name</th>
                <th>Counselor Name</th>
                <th>Intake Month</th>
                <th>Intake Year</th>
                <th>Region</th>
                <th>Country</th>
                <th>University</th>
                <th>Program Name</th>
                <th>Study Program</th>
                <th>Pathway</th>
                <th>Visa Number/Coe Number</th>
                </tr>
            </thead>
            <tbody>
               
                @foreach ($enquiries as $enquiry)
                    <tr>
                    <td  class="text-center">{{$enquiry->id}}</td>
                    <td  class="text-center">{{$enquiry->visa_date}}</td>
                    <td  class="text-center">{{$enquiry->date_of_birth}}</td>
                    <td  class="text-center">{{$enquiry->enrollment_number}}</td>
                    <td  class="text-center">{{$enquiry->name}}</td>
                    <td  class="text-center">{{$enquiry->user->name}}</td> 
                    <td class="text-center">{{$enquiry->target_enquiry ? $enquiry->target_enquiry->intake_month_name : "none"}}</td>
                  
                        <td class="text-center">{{$enquiry->target_enquiry ? $enquiry->target_enquiry->intake_year : "none"}}</td>
                        <td class="text-center">{{$enquiry->province ? $enquiry->province->name : "none"}}</td>
                        <td class="text-center">{{$enquiry->country ? $enquiry->country->name : "none"}}</td>
                        <td class="text-center">{{$enquiry->university ? $enquiry->university->title : "none"}}</td>
                        <td class="text-center">{{$enquiry->program}}</td>
                        <td class="text-center">{{$enquiry->program_study}}</td>
                        <td class="text-center">{{$enquiry->pathway}}</td>
                        <td class="text-center">{{$enquiry->reference_number}}</td>
                         
                      
                    </tr>
            @endforeach
            </tbody>
        </table>
       
    </div>
</body>

</html>
<!-- commission_amount
: 
0
councelor_commission
: 
"false"
target_enquiry
: 
Object
created_at
: 
"2023-03-15T12:45:55.000000Z"
enquiry_id
: 
174886 -->