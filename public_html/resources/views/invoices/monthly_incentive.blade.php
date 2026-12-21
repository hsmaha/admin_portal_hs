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
                                     Counselor: {{ $user->name }}<br>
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
                    <th>Incentive Type</th>
                </tr>
            </thead>
            <tbody>
                @if (count($incentives) > 0)
                    @foreach ($incentives as $incentive)
                        <tr>
                            <td>{{ $incentive->enquiry->id }}</td>
                            <td>{{ optional($incentive->enquiry)->name }}</td>
                            <td>{{ optional($incentive->enquiry)->total_fees }}</td>
                            <td>{{ optional($incentive->enquiry)->payments_sum_amount }}</td>
                            <td>{{ $incentive->payment->country->name ?? '' }}</td>
                            <td>{{ $incentive->amount }}</td>
                            <td>{{ $incentive->incentive_month_year }}</td>
                            <td>{{ optional($incentive->payment)->created_at }}</td>
                            <td>{{ optional($incentive->payment)->payment_mode }}</td>
                            <td>{{ $incentive->payment->bank->title ?? '' }}</td>
                            <td>{{ $incentive->type }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" class="text-center">No data available</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="table-responsive">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td colspan="2">
                        <table class="table text-right">
                            <tbody>
                                <tr>
                                    <td style="width: 65%"></td>
                                    <td style="padding:0px">
                                        <p class="text-right" style="font-size: 15px;border:solid 1px red;padding: 10px;">{{ date('F') }} New Registrations Claim {{ number_format($grandIncentiveTotal, 2) }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
        <hr />
        <p class="text-center">Dues Summary</p>
        <p>Visa Center Application Submission</p>
        <table class="table-bordered table">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Country</th>
                    <th>Booking Amount</th>
                    <th>Received Amount</th>
                    <th>Dues Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $visaCenterDues = 0;
                @endphp
                @if (count($visaCenterEnquiries) > 0)

                    @foreach ($visaCenterEnquiries as $visaCenterEnquiry)
                        @php
                            $remainingAmount = $visaCenterEnquiry->total_fees - $visaCenterEnquiry->payments_sum_amount;
                            $visaCenterDues += $remainingAmount;
                        @endphp
                        <tr>
                            <td>{{ $visaCenterEnquiry->id }}</td>
                            <td>{{ $visaCenterEnquiry->name }}</td>
                            <td>{{ $visaCenterEnquiry->country->name ?? '' }}</td>
                            <td>{{ $visaCenterEnquiry->total_fees }}</td>
                            <td>{{ $visaCenterEnquiry->payments_sum_amount ?? 'No Payment' }}</td>
                            <td>{{ $remainingAmount }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center">No data available</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="table-responsive">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td colspan="2">
                        <table class="table text-right">
                            <tbody>
                                <tr>
                                    <td style="width: 65%"></td>
                                    <td style="padding:0px">
                                        <p class="text-right" style="font-size: 15px;border:solid 1px red;padding: 10px;">Visa Center Dues Total  {{ number_format($visaCenterDues, 2) }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
        <hr />
        <p>Visa Grant Application Submission</p>
        <table class="table-bordered table">
            <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Country</th>
                    <th>Booking Amount</th>
                    <th>Received Amount</th>
                    <th>Dues Amount</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $visaCenterGrantDues = 0;
                @endphp
                @if (count($visaCenterGrantEnquiries) > 0)

                    @foreach ($visaCenterGrantEnquiries as $visaCenterGrantEnquiry)
                        @php
                            $remainingAmount = $visaCenterGrantEnquiry->total_fees - $visaCenterGrantEnquiry->payments_sum_amount;
                            $visaCenterGrantDues += $remainingAmount;
                        @endphp
                        <tr>
                            <td>{{ $visaCenterGrantEnquiry->id }}</td>
                            <td>{{ $visaCenterGrantEnquiry->name }}</td>
                            <td>{{ $visaCenterGrantEnquiry->country->name ?? '' }}</td>
                            <td>{{ $visaCenterGrantEnquiry->total_fees }}</td>
                            <td>{{ $visaCenterGrantEnquiry->payments_sum_amount ?? 'No Payment' }}</td>
                            <td>{{ $remainingAmount }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="text-center">No data available</td>
                    </tr>
                @endif
            </tbody>
        </table>
        <div class="table-responsive">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td colspan="2">
                        <table class="table text-right">
                            <tbody>
                                <tr>
                                    <td style="width: 65%"></td>
                                    <td style="padding:0px">
                                        <p class="text-right" style="font-size: 15px;border:solid 1px red;padding: 10px;">Visa Grant Dues Total  {{ number_format($visaCenterGrantDues, 2) }}</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
