<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commission Slip</title>
    <!-- Include Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body { margin: 10px; }
        html { margin: 0px}
                .invoice-box {
                    /* max-width: 800px; */
                    margin: 25px ;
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

        <div style="margin-top:150px">
            <div>
                {{-- <b>Cheque No.:</b> {{$check_num}} <br />
                <b>Bank Name:</b> {{$bank_name}} <br />
                <b>Total Paid Commission:</b> {{$totalCurr.$currency}} <br />
                <b>Total Paid Commission In Rupees:</b> {{ $totalpkr }}PKR
                <br />
                <b>After Less 1%:</b> <br />
                <b>Total Paid Commission:</b> {{$totalCurr_with_tax.$currency}} <br />
                <b>Total Paid Commission In Rupees:</b> {{ $totalpkr_with_tax }}PKR --}}
                {{-- <img src="{{ $imageDataUri }}" alt="PDF Image">
                <iframe src="{{ asset('https://www.hsconsultants.net/public/storage/payments/16951304057814.pdf') }}" width="60%" height="400px"></iframe> --}}
            </div>
        </div>
    </div>
   <div>
  <!-- Include Bootstrap JS (optional) -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>