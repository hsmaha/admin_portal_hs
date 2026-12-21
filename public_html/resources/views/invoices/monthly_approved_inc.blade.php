<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Month Incentive</title>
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
        .totaldiv{
            display:flex !important;
            justify-content:space-between !important;
        }

    </style>
</head>

<body>
    <div class="invoice-box m-4">
        <table cellpadding="0" cellspacing="0">
            <tr class="top" >
                <td >
                    <table>
                        <tr>
                            <td class="title" style="width: 65%;">
                            <img src="https://hsconsultants.net/assets/images/hs-logo.png"
                                    style="width:100%; max-width:200px;">
                            
                            </td>
                            <td colspan="3">
                            <div style="border:solid 1px red;padding: 10px;font-size: 15px;">
                                     Created Date: {{ date('F d, Y') }}<br>
                                     Incentive Period: {{$lastmonth}}<br>
                                     Name: {{$user->name}}<br>
                                     Approved By: Mr. Humail
                                     @isset($policy)<br>Eligibility: {{ $policy['status'] }}@if($policy['rate'] > 0) (Rate: {{ number_format($policy['rate']) }} / registration)@endif @endisset
                                </div>
                             </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
       
        <p class="text-left"><b>List Of Paid Incentive Of Period {{$lastmonth }}</b></p>
        <table class="table-bordered table table-data">
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Adjusted Amount</th>
                    <th>Reason</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Booking Amount</th>
                    <th>Total Rec Amt</th>
                    <th>Country</th>
                    <th>Incentive Claim</th>
                    <th>Incentive Month Year</th>
                    <th>Created Date</th>
                    <th>Payment Mode</th>
                    <th>Bank</th>
                </tr>
            </thead>
            <tbody>
            @if (count($data) > 0)
                    @foreach ($data as $incentive)
                        <tr>
                            <td >
                                @if( $incentive->adj_amount == '-')
                                <p class="text-success">Approved</p>
                                @else
                                <p class="text-warning">Adjusted</p>
                                @endif
                            </td>
                            <td>{{ $incentive->adj_amount }}</td>
                            <td>{{ $incentive->reason }}</td>
                            <td>{{ $incentive->std_id }}</td>
                            <td>{{ $incentive->std_name }}</td>
                            <td>{{ $incentive->booking_amt }}</td>
                            <td>{{ $incentive->total_amt_recv }}</td>
                            <td>{{ $incentive->country }}</td>
                            <td>{{ (isset($eligibleRate) && $incentive->adj_amount == '-') ? number_format($eligibleRate) : $incentive->inc_amt }}</td>
                            <td>{{ $incentive->inc_month_year }}</td>
                            <td>{{ $incentive->createdat }}</td>
                            <td>{{ $incentive->payment_mode }}</td>
                            <td>{{ $incentive->bank }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" class="text-center">No data available</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <table cellpadding="0" cellspacing="0">
                <tr class="top" >
                    <td >
                        <table>
                            <tr>
                                <td class="title" style="width: 65%;">
                                &nbsp;&nbsp;&nbsp;
                                </td>
                                <td colspan="3">
                                <div style="border:solid 1px red;padding: 10px;font-size: 15px;">
                                        Total Incentive Amount: {{ number_format($total) }}
                                        @isset($baseTotal)<br><small style="font-size:11px;">(at base rate: {{ number_format($baseTotal) }})</small>@endisset
                                    </div>
                                 </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
    </div>
</body>

</html>