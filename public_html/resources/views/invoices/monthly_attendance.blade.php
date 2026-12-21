<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Attendance Sheet</title>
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
            font-size: 18px;
        }
        tbody td {
            font-size: 17px;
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
                            <td class="title" >
                            {{-- <img src="https://hsconsultants.net/assets/images/hs-logo.png"
                                    style="width:100%; max-width:200px;">
                             --}}
                              <img src="https://hsconsultants.net/assets/images/header.png" style="width:100%;">
                            </td>
                            {{-- <td colspan="3">
                            <div style="border:solid 1px red;padding: 10px;font-size: 15px;">
                                     Created Date: {{ date('F d, Y') }}<br>
                                     Incentive Month: <br>
                                     Name: {{$user->name}}<br>
                                     Approved By: Mr. Humail
                                </div>
                             </td> --}}
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
       
        <h4 class="text-center"><b>{{$user->name}} Monthly Attendance Record {{$lastMonth->format('F Y')}}</b></h4>
        <div class="text-right" style="margin-top:10px; font-size:18px;">
    <strong>Note:</strong>
    <span style="background-color:#fff9c4; padding:2px 8px; border:1px solid #ddd;">Late</span>
    <span style="background-color:#ffcdd2; padding:2px 8px; border:1px solid #ddd;">Absent</span>
</div>
        <table class="table-bordered table table-data">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Late</th>
                    <th>Penalty</th>
                    <th>Half Days</th>
                    <th>Absent</th>
                    <th>Day</th>
                    <th>Holiday</th>
                    <th>Check In Time</th>
                    <th>Check Out Time</th>
                    <th>Allowed Early/Late</th>
                    <th>Reason</th>
                </tr>
            </thead>
            <tbody>
            @if (count($attendanceLogs) > 0)
                    @foreach ($attendanceLogs as $attendance)
                        <tr style="background-color: {{ $attendance->late ? '#fff9c4' : ($attendance->is_absent == 1 ? '#ffcdd2' : 'none') }};">
                            <td>{{ $attendance->attendance_machine_id}}</td>
                            <td>{{ $attendance->date }}</td>
                           <td>{{ $attendance->check_in}}</td>
                           <td>{{ $attendance->check_out}}</td>
                           <td >{{ $attendance->late}}</td>
                           <td>{{ $attendance->penalty}}</td>
                           <td>{{ $attendance->half_days == 1 ? "Yes": "No"}}</td>
                           <td>{{ $attendance->is_absent == 1 ? "Yes": "No"}}</td>
                           <td>{{ $attendance->day}}</td>
                           <td>{{ $attendance->holiday}}</td>
                           <td>{{ $attendance->on_duty}}</td>
                           <td>{{ $attendance->off_duty}}</td>
                           <td>{{$attendance['allow_late/early'] == 1 ? "Yes": "No"}} </td>
                           <td>{{ $attendance->justify_reason}}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="10" class="text-center">No data available</td>
                    </tr>
                @endif
            </tbody>
        </table>
      
    </div>
</body>

</html>