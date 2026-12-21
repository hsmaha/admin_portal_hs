@php
// print_r($inc)
// echo '<pre>',print_r($social_audit_data),'</pre>';
// gettype($social_audit_data);
// print_r($grandIncentiveTotal)

@endphp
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
            font-size: 20px;
        }
        tbody td {
            font-size: 20px;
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
                                     Name: {{$name}}<br>
                                     
                                </div>
                             </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
       
       <h3 class="text-center mt-4">Social Media Audit Report of {{$name}}</h3>
        <table class="table-bordered table table-data">
            <thead>
                <tr>
                    <th>Sno.</th>
                    <th>Post Title</th>
                    <th>Reaction</th>
                    
                </tr>
            </thead>
            <tbody>
            @if (count($social_audit_data) > 0)
            @php
            $sno=1;
            @endphp
            @foreach($social_audit_data as $data)
                        <tr>
                            <td>{{ $sno++ }}</td>
                            <td>{{ $data->title }}</td>
                            <td>{{ $data->$name = 1 ? "Yes" :"No" }}</td>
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