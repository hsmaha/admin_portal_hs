<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>{{ $invoice['name'] }}</title>
        <style>
            * {
                -webkit-box-sizing: border-box;
                -moz-box-sizing: border-box;
                box-sizing: border-box;
            }

            h1,h2,h3,h4,h5,h6,p,span,div { 
                font-family: DejaVu Sans; 
                font-size:10px;
                font-weight: normal;
            }

            th,td { 
                font-family: DejaVu Sans; 
                font-size:10px;
            }

            .panel {
                margin-bottom: 20px;
                background-color: #fff;
                border: 1px solid transparent;
                border-radius: 4px;
                -webkit-box-shadow: 0 1px 1px rgba(0,0,0,.05);
                box-shadow: 0 1px 1px rgba(0,0,0,.05);
            }

            .panel-default {
                border-color: #ddd;
            }

            .panel-body {
                padding: 15px;
            }

            table {
                width: 100%;
                max-width: 100%;
                margin-bottom: 0px;
                border-spacing: 0;
                border-collapse: collapse;
                background-color: transparent;

            }

            thead  {
                text-align: left;
                display: table-header-group;
                vertical-align: middle;
            }

            th, td  {
                border: 1px solid #ddd;
                padding: 6px;
            }

            .well {
                min-height: 20px;
                padding: 19px;
                margin-bottom: 20px;
                background-color: #f5f5f5;
                border: 1px solid #e3e3e3;
                border-radius: 4px;
                -webkit-box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
                box-shadow: inset 0 1px 1px rgba(0,0,0,.05);
            }
        </style>
       
    </head>
    <body>
        <header>
            <div style="position:absolute; left:0pt; width:250pt;">
                <img class="img-rounded" height="40" src="{{ $invoice['logo'] }}">
            </div>
            <div style="margin-left:300pt;">
                <b>Date: </b> {{ strftime('%d %B %Y, %H:%M', strtotime($invoice['date'])) }}<br />
                {{-- @if ($invoice->due_date)
                    <b>Due date: </b>{{ $invoice->due_date->formatLocalized('%A %d %B %Y') }}<br />
                @endif --}}
                @if ($invoice['number'])
                    <b>Invoice #: </b> {{ $invoice['number'] }}
                @endif
                <br />
            </div>
            <br />
            {{-- <h2>{{ $invoice['name'] }} {{ $invoice['number'] ? '#' . $invoice['number'] : '' }}</h2> --}}
        </header>
        <main>
            <div style="clear:both; position:relative;">
                <div style="position:absolute; left:0pt; width:250pt;">
                    <h4>Business Details:</h4>
                    <div class="panel panel-default">
                        <div class="panel-body">
                            {{ $invoice['business_details']['name'] }}<br />
                            {{ $invoice['business_details']['phone'] }}<br />
                            {{ $invoice['business_details']['location'] }}<br />
                            {{ $invoice['business_details']['city'] }}<br />
                            {{-- {{ $invoice['business_details']['zip'] }} <br /> --}}
                            {{ $invoice['business_details']['country'] }}<br />
                        </div>
                    </div>
                </div>
                <div style="margin-left: 300pt;">
                    <h4>Customer Details:</h4>
                    <div class="panel panel-default">
                        <div class="panel-body">
                            {{ $invoice['customer_details']['name'] }}<br />
                            {{ $invoice['customer_details']['phone'] }}<br />
                            {{-- {{ $invoice['customer_details']['location'] }}<br /> --}}
                            {{-- {{ $invoice['customer_details']['zip'] }} {{ $invoice['customer_details']['city'] }} --}}
                            {{-- {{ $invoice['customer_details']['country'] }}<br /> --}}
                        </div>
                    </div>
                </div>
            </div>
            <h4 style="margin-top: 70px;">Items:</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Price</th>
                        <th>Amount</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice['items'] as $key => $item)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['price'] }} </td>
                            <td>{{ $item['ammount'] }}</td>
                            <td>{{ $item['totalPrice'] }} </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="clear:both; position:relative;">
                @if($invoice['notes'])
                    <div style="position:absolute; left:0pt; width:250pt;">
                        <h4>Notes:</h4>
                        <div class="panel panel-default">
                            <div class="panel-body">
                                {{ $invoice['notes'] }}
                            </div>
                        </div>
                    </div>
                @endif
                <div style="margin-left: 300pt;">
                    <h4>Total:</h4>
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <td><b>Subtotal</b></td>
                                <td>{{ number_format($invoice['total_collected_fees'], 2) }} </td>
                            </tr>
                            @if ($invoice['remaining_fees'])
                            <tr>
                                <td><b>Dues Amount</b></td>
                                <td><b>{{ number_format($invoice['remaining_fees'], 2) }}</b></td>
                            </tr>
                            @endif
                            <tr>
                                <td><b>TOTAL</b></td>
                                <td><b>{{ number_format($invoice['total_fees'], 2) }}</b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($invoice['footnote'])
                <br /><br />
                <div class="well">
                    {{ $invoice['footnote'] }}
                </div>
            @endif
        </main>

    </body>
</html>
