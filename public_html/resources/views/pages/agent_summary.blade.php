<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission Slip</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { margin: 10px 10px 10px 10px; padding: 10px 10px 10px 10px}
        html { margin: 0px}
                .invoice-box {
                    /* max-width: 800px; */
                    margin: 25px ;
                    padding: 10px;
                    /* border: 1px solid #eee;
                    box-shadow: 0 0 10px rgba(0, 0, 0, .15); */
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
    <table cellpadding="0" cellspacing="0" style="width:100%;margin-bottom:20px">
        <tr class="top " >
            <td >
                    <div >
                        <div class="title" style="width: 80%;">
                            <img src="https://www.hsconsultants.net/assets/images/hs-logo.png"
                                style="width:100%; max-width:250px;">
                        </div>
                       
                    </div>
            </td>
        </tr>
    </table>
    <div style="margin-top:60px">
    <div style=" position:fixed;
    width:40%;
   " >
       <b>Agent Name: </b>&nbsp;{{$content['ag_name']}}
    </div>
    <div style="position:fixed; right:40; overflow:hidden">
        <b>Dated:</b> {{ date('F d, Y') }}<br>
           
    </div>
    </div>
</div>
        <div class="text-center" style="height:auto;margin-bottom:30px">
        <h5>Commission Details</h5>
        </div>
       
<div class="table-responsive" style="height:auto">
       
    <table class="table table-bordered" style="margin-left:10px;margin-right:20px">
        <thead class="thead-light">
            <tr>
                <th>Student ID</th>
                <th>Student Name</th>
                <th>Agent</th>
                <th>Pay In Rupees</th>
                <th>Rate</th>
                <th>Company Share</th>
            </tr>
        </thead>
        <tbody>
            
               
                @foreach ($records as $value)
                {{-- @foreach ($value  as $data) --}}
                <tr>
                    @if( $value->ag_name === $content['ag_name'])
                    <td>
                        {{$value->std_id}}
                    </td>
                    <td>
                        {{$value->student_name}}
                    </td>
                    <td>
                        {{$value->ag_name}}
                    </td>
                    <td>
                        {{$value->pay_rupees . 'PKR'}}
                    </td>
                    <td>
                        {{$value->rate_today}}
                    </td>
                    <td>
                        {{$value->company_share}}
                    </td>
                    @endif
                
                
                </tr>
                @endforeach
        </tbody>
        </table>
        <hr>
        <div class="d-flex justify-content-between mt-4">
            <div></div>
            <div class="float-right pr-4">
                <h6>Total </h6>
                <div style="font-size: 18px"><b>Paid in PKR: </b> {{ $content['total_pay'] . 'PKR'}}</div>
    
                <div style="font-size: 18px"><b>Company Share in PKR: </b> {{$content['total_share'] . 'PKR'}}</div>
            </div>
        </div>
</div>
</body>
</html>

