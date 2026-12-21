

<!doctype html>
<html>
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Slip Invoice</title>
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
            text-align: center;
            height: auto;
            
        }

        .myInvoice table {
            width: auto;
            max-width: 100%;
            line-height: inherit;
            text-align: left;
        }

        .myInvoice table td {
            
            padding:5px 0px 5px 77px;
            vertical-align: top;
        }

        .myInvoice table tr.top table td {
            padding-bottom: 20px;
        }

        .myInvoice table tr.top table td.title {
            font-size: 45px;
            line-height: 45px;
            color: #333;
        }

        .myInvoice table tr.information table td {
            padding-bottom: 40px;
        }

        .myInvoice table tr.heading td {
            background: #eee;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }

        .myInvoice table tr.details td {
            padding-bottom: 20px;
        }

        .myInvoice table tr.item td {
            border-bottom: 1px solid #eee;
        }

        .myInvoice table tr.item.last td {
            border-bottom: none;
        }

        .myInvoice table tr.total td:nth-child(2) {
            border-top: 2px solid #eee;
            font-weight: bold;
        }

        thead th {
            font-size: 13px;
        }
        tbody td {
            font-size: 13px;
        }
        .float-right{
            float:right;
        }
        .totaldiv{
            display:flex !important;
            justify-content:space-between !important;
        }
        .tbold{
            font-weight: bolder;
        }
        .margin-left:{
            margin-left: 6px
        }
        .myhead{
            border: 2px solid;
            font-weight: bolder
        }
        .mainDiv1{
            display: flex;
            flex-direction: column;
        padding: 0px !important

            /* justify-content: space-between; */
            /* border: solid */
        }
        .dIn{
            position: relative;
            height: auto;
            display: inline-block;
            margin-top: 70px;
            box-sizing: border-box;
            width: 33%;
        }
        .dhIn{
            position: relative;
            height: auto;
            display: inline-block;
            box-sizing: border-box;
            width: 33%;
        }
        .midDiv{
            /* margin-left: 15px;
            margin-right: 15px */
        }
       .sideDiv{
        margin: 0px !important;
        padding: 0px !important;
       }
       .mytab{
        /* border: solid; */
        display: inline-block;
        box-sizing: border-box;
        width: 40%;
       }
       .d2In{
        position: relative;
            height: auto;
            display: inline-block;
            margin-top: 9px;
            box-sizing: border-box;
            width: 33%;
       }
       
       .myhead1{
        border-top:solid;
        height:0%
       }
       .myhead5{
        border-top:solid;
        height:auto
       }
       .d3In{
        position: relative;
            height: auto;
            display: inline-block;
            margin-top: 1px;
            box-sizing: border-box;
            width: 33%;
       }
       .d4In{
        position: static;
            height: auto;
            margin-top: 90px;
            width: 33%;
       }
       .dh4In{
        position: static;
            height: auto;
            width: 33%;
       }
       .d42In{
        position: static;
            height: auto;
            margin-top: 9px;
            width: 33%;
       }
       .d43In{
        position: static;
            height: auto;
            margin-top: 1px;
            width: 33%;
       }
       .d5In{
        position: static;
            height: auto;
            margin-top: 90px;
            width: 50%;
            
       }
       .dh5In{
        position: relative;
            height: auto;
            display: inline-block;
            box-sizing: border-box;
        /* position: static;
            height: auto;
            margin-top: 9px;*/
            width: 49%; 
       }
       .d52In{
        position: relative;
            height: auto;
            display: inline-block;
            margin-top: 9px;
            box-sizing: border-box;
        /* position: static;
            height: auto;
            margin-top: 9px;*/
            width: 49%; 
            
       }
       .d53In{
        position: static;
            height: auto;
            margin-top: 1px;
            width: 49%;
            
       }
       .main5Div{
        position: relative; /* Ensure positioning context for child */
        /* border: 1px solid #ccc; */
        /* padding: 0; */
       }
    </style>
</head>

<body>
    <div class="invoice-box m-4">
        
        <div class="text-center">
        <img src="https://hsconsultants.net/assets/images/header.png" style="width:100%;">
        <h6 class="text-center mt-4"><b>SALARY SLIP FOR THE MONTH OF {{$CmonthYear}}</b> </h6>
        </div>
        
        <div class="myInvoice pt-2 mt-4">

            <table class="mt-4" cellpadding="0" cellspacing="0">
                <tr class="top" >
                    <td class="tbold pl-1">Employee ID:</td>
                    <td >{{ $salSlipData['userID'] }}</td>

                    <td></td>

                    <td class="tbold">Month Days:</td>
                    <td >{{ $salSlipData['monthDays'] }}</td>
                    
                    <td></td>
                    
                    <td class="tbold">Status:</td>
                    <td >{{ $salSlipData['ustatus'] }}</td>
                </tr>
               <tr class="top" >
                    <td class="tbold pl-1">Employee Name:</td>
                    <td colspan="2">{{ $salSlipData['username']['first_name']." ".$salSlipData['username']['last_name'] }}</td>

                    {{-- <td></td> --}}

                    <td class="tbold">Present Days:</td>
                    <td >{{ $salSlipData['presentDays'] }}</td>

                    <td></td>

                    <td class="tbold">Leaves Taken:</td>
                    <td >{{ $salSlipData['leavesTaken'] }}</td>
                    
                </tr>
               <tr class="top" >
                    <td class="tbold pl-1">Designation:</td>
                    <td colspan="2">{{ $salSlipData['username']['designation'] }}</td>

                    {{-- <td></td> --}}

                    <td class="tbold">Lates:</td>
                    <td >{{ $salSlipData['lates'] }}</td>

                    <td></td>

                    <td class="tbold">Leaves Allowed:</td>
                    <td >{{ $salSlipData['allowLeave'] }}</td>
                    
                </tr>
               <tr class="top" >
                    <td class="tbold pl-1">Bank Account # :</td>
                    <td colspan="2">{{ $salSlipData['bankTitle'] }}</td>

                    {{-- <td></td> --}}

                    <td class="tbold">Half Days:</td>
                    <td >{{ $salSlipData['halfDays'] }}</td>

                    <td></td>

                    <td class="tbold">Extra Leaves:</td>
                    <td >{{ $salSlipData['exleavesTaken'] }}</td>
                    
                </tr>
               <tr class="top" >
                    <td class="tbold pl-1">Bank Name:</td>
                    <td colspan="2" >{{ $salSlipData['BankName'] }}</td>

                    {{-- <td></td> --}}

                    <td class="tbold">Pay Days:</td>
                    <td >{{ $salSlipData['payDays'] }}</td>

                    <td></td>

                    <td class="tbold">Balance Leaves:</td>
                    <td >{{ $salSlipData['balanceLeave'] }}</td>
                    
                </tr>
                
        </table>
    </div>
    
    <div class="mainDiv">
        <div class="dIn sideDiv">
            <div class="myhead">Salary
            </div>
           
        </div>
        <div class="dIn midDiv">
            <div class="myhead">Earnings
            </div>
            
        </div>
        <div class="dIn">
            <div class="myhead">Deductions
            </div>
           
        </div>
    </div>
    <div class="mainDiv">
        <div class="d2In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Account</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>Amount</b></p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Basic Salary</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['uSalary'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Medical Allowance</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['medicalAllowance'] }}</p></td>
                </tr>

                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>

                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr> 
               <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
                
            </table>
        </div>
        <div class="d2In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Account</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>Amount</b></p></td>
                </tr>
                <tr>

                    <td style="padding-left: 12px">Special Allowance</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['specialAllowance'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Incentives</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['uIncentive'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Commission</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['Usercommission'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Annual Bonus</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['annualBonus'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Miscellaneous</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['misc'] }}</p></td>
                </tr>
            </table>  
        </div>
        <div class="d2In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Account</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>Amount</b></p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Income Tax (Monthly)</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['incomeTax'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Loan Recovery</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['loanRecovery'] }}</p></td>
                </tr>

                <tr>
                    <td style="padding-left: 12px">Late Arrival</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['lateArival'] }}</p></td>
                </tr>

                <tr>
                    <td style="padding-left: 12px">Leaves</td>
                    <td ><p style="float: right; margin-right:12px">{{ $salSlipData['totalLeavesD'] }}</p></td>
                </tr>
                <tr>
                    <td style="padding-left: 12px">Registration Refund</td>
                    <td><p style="float: right; margin-right:12px">{{ $salSlipData['regisRefund'] }}</p></td>
                </tr>
            </table>
           
        </div>
    </div>
    <div class="mainDiv">
        <div class="dhIn ">
            <div class="myhead1">
            </div>
           
        </div>
        <div class="dhIn midDiv">
            <div class="myhead1">
            </div>
            
        </div>
        <div class="dhIn">
            <div class="myhead1">
            </div>
           
        </div>
    </div>

    <div class="mainDiv">
        <div class="d3In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Gross Salary</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>{{ $salSlipData['grossSalary'] }}</b></p></td>
                </tr>
                
        </table>
        </div>
        <div class="d3In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Total Earnings</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>{{ $salSlipData['totalEarnings'] }}</b></p></td>
                </tr>
                
        </table>
        </div>
        <div class="d3In">
            <table style="width: 100%">
                <tr>
                    <td style="padding-left: 12px"><b>Total Deductions</b></td>
                    <td ><p style="float: right; margin-right:12px"><b>{{ $salSlipData['totalDeduct'] }}</b></p></td>
                </tr>
                
        </table>
        </div>
    </div>

{{-- -----------------------------------------------------loan----------------------- --}}
<br>
@php
$loanAmount=$salSlipData['loanAmmount'];
@endphp
@if($loanAmount != 0)
        <div class="mainDiv">
            <div class="d4In sideDiv">
                <div class="myhead">Loan
                </div>
            
            </div>
        
        </div>
        <div class="mainDiv">
            <div class="d42In">
                <table style="width: 100%">
                    <tr>
                        <td style="padding-left: 12px"><b>Loan Period</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ $salSlipData['loanPeriod'] }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Loan Amount</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ $salSlipData['loanAmmount'] }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Loan Recovered</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ $salSlipData['loanRecover'] }}</p></td>
                    </tr>
    
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="mainDiv">
            <div class="dh4In ">
                <div class="myhead1">
                </div>
               
            </div>
        </div>

        <div class="mainDiv">
            <div class="d43In">
                <table style="width: 100%">
                    <tr>
                        <td style="padding-left: 12px"><b>Balance Amount</b></td>
                        <td ><p style="float: right; margin-right:12px"><b>{{ $salSlipData['balanceLoan'] }}</b></p></td>
                    </tr>
                    
            </table>
            </div>
        </div>
    @endif

        <hr/>
{{-- -------------------------------------------------------remarks----------------------- --}}
@if(isset($salSlipData['annualTax']))
        {{-- Income tax summary (left) + remarks (right). A plain table: dompdf does not lay out floats/inline-blocks side by side reliably --}}
        <table style="width: 100%; margin-top: 30px; border-collapse: collapse">
            <tr>
                <td style="width: 48%; vertical-align: top; padding: 0">
                    <div class="myhead" style="text-align: center; font-size: 15px">Income Tax Summary</div>
                    <table style="width: 100%; margin-top: 9px">
                        <tr>
                            <td style="padding-left: 12px" colspan="2"><b>{{ $salSlipData['taxYear'] }}</b></td>
                        </tr>
                        <tr>
                            <td style="padding-left: 12px"><b>Annual Tax</b></td>
                            <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['annualTax']) }}</p></td>
                        </tr>
                        <tr>
                            <td style="padding-left: 12px"><b>Tax Deducted This Year</b></td>
                            <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['taxYtd']) }}</p></td>
                        </tr>
                        <tr>
                            <td style="padding-left: 12px"><b>Remaining Tax</b></td>
                            <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['taxRemaining']) }}</p></td>
                        </tr>
                    </table>
                </td>
                <td style="width: 4%; padding: 0"></td>
                <td style="width: 48%; vertical-align: top; padding: 0">
                    <div class="myhead" style="text-align: center; font-size: 15px">Remarks</div>
                    <div style="border-bottom: solid; margin-top: 9px">
                        <table style="width: 100%">
                            <tr>
                                <td style="padding-left: 12px;"><b>Gross Salary</b></td>
                                <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['grossSalary'] }}</p></td>
                            </tr>
                            <tr>
                                <td style="padding-left: 12px"><b>Total Earnings</b></td>
                                <td ><p style="float: right; margin-right:12px">{{ $salSlipData['totalEarnings'] }}</p></td>
                            </tr>
                            <tr style="border-bottom: solid">
                                <td style="padding-left: 12px;"><b>Total Deductions</b></td>
                                <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['totalDeduct'] }}</p></td>
                            </tr>
                            <tr>
                                <td style="padding-left: 12px;"><b>Net Salary</b></td>
                                <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['netSalary'] }}</p></td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table><br>
@else
        <div class="main5Div">
            @if(isset($salSlipData['annualTax']))
            <div class="d5In sideDiv" style="float: left; width: 46%;">
                <div class="myhead">Income Tax Summary
                </div>
            </div>
            @endif
            <div class="d5In sideDiv" style="float: right;">
                <div class="myhead">Remarks
                </div>
            
            </div>
        
        </div>
        <div class="main5Div">
            @if(isset($salSlipData['annualTax']))
            <div class="d52In" style="width: 46%; margin-top:20px; margin-right: 4%; vertical-align: top">
                <table style="width: 100%">
                    <tr>
                        <td style="padding-left: 12px" colspan="2"><b>{{ $salSlipData['taxYear'] }}</b></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Annual Tax</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['annualTax']) }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Tax Deducted This Year</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['taxYtd']) }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Remaining Tax</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ number_format((float) $salSlipData['taxRemaining']) }}</p></td>
                    </tr>
                </table>
            </div>
            @else
            <div class="d52In">&nbsp;</div>
            <div class="d52In">&nbsp;</div>
            @endif
            <div class="d52In" style="border-bottom: solid;margin-top:20px">
                <table style="width: 100%">
                    <tr>
                        <td style="padding-left: 12px;"><b>Gross Salary</b></td>
                        <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['grossSalary'] }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px"><b>Total Earnings</b></td>
                        <td ><p style="float: right; margin-right:12px">{{ $salSlipData['totalEarnings'] }}</p></td>
                    </tr>
                    <tr style="border-bottom: solid">
                        <td style="padding-left: 12px;"><b>Total Deductions</b></td>
                        <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['totalDeduct'] }}</p></td>
                    </tr>
                    <tr>
                        <td style="padding-left: 12px;"><b>Net Salary</b></td>
                        <td ><p style="float: right; margin-right:12px;">{{ $salSlipData['netSalary'] }}</p></td>
                    </tr>
                </table>
            </div>
        </div><br>
@endif

        @if($loanAmount == 0)
        <br>
        <br>
        <br>
        <br>
        <br>
        @endif
       <div><p><b>This is computer generated slip no signature required.</b></p></div>
        <div style="overflow: hidden; height: auto;">
            <img src="https://hsconsultants.net/assets/images/footer.png" style="display: block; width: 102%; height: auto; object-fit: contain;margin-left:35px">
        </div>

</div>

</body>
</html>