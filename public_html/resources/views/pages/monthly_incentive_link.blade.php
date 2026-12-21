<?php
// print_r($publicIncs);
// echo '<pre>',print_r($visaCenterEnq[0][0]),'</pre>';
// gettype($visaCenterEnq);
// print_r($grandIncentiveTotal)
// dd($publicIncs) 
    ?>
<html>
    <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Monthly Staff Incentives - HS Consultants Pvt. Ltd</title>
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<style>
    :root {
        --hs-navy: #10163a;
        --hs-navy-2: #19212b;
        --hs-navy-deep: #091352;
        --hs-gold: #fdda0d;
        --hs-gold-soft: rgba(253, 218, 13, .4);
        --hs-gold-tint: rgba(253, 218, 13, .12);
        --hs-accent: var(--hs-navy);
        --hs-accent-dark: var(--hs-navy-deep);
        --hs-bg: #f5f6f7;
        --hs-border: #e2e4e8;
        --hs-text: #2c2c2c;
        --hs-muted: #6b7280;
    }

    body {
        background-color: var(--hs-bg);
        color: var(--hs-text);
        font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    a { color: #495057; }
    a:hover { color: var(--hs-accent); }

    /* Top header banner */
    .hs-header {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        /* background: #fff; */
        border-radius: 20px;
        /* box-shadow: 0 10px 30px rgba(60,40,110,.10); */
        padding: .5rem 1.5rem;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .hs-header-brand {
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }
    .hs-header-logo {
        max-width: 420px;
        width: 100%;
        display: block;
    }
    .hs-header-deco {
        position: relative;
        flex: 1;
        display: none;
        align-items: center;
        height: 60px;
    }
    @media (min-width: 992px) {
        .hs-header-deco { display: flex; }
    }
    .hs-deco-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--hs-gold);
        margin-left: 12%;
        flex-shrink: 0;
    }
    .hs-deco-path {
        flex: 1;
        border-top: 2px dashed var(--hs-gold-soft);
        margin: 0 .75rem;
        transform: translateY(-16px);
    }
    .hs-deco-plane {
        color: var(--hs-gold);
        font-size: 1.4rem;
        transform: rotate(35deg) translateY(-20px);
        margin-right: 12%;
    }

    /* Header info cards */
    .hs-header-info {
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        gap: .75rem;
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }
    .hs-info-card {
        display: flex;
        align-items: center;
        gap: .6rem;
        background: white;
        border-right: 3px solid var(--hs-gold);
        border-radius: 10px;
        padding: .5rem .9rem;
        min-width: 190px;
    }
    .hs-info-icon {
        width: 2.2rem;
        height: 2.2rem;
        border-radius: 8px;
        background: var(--hs-gold-soft);
        color: var(--hs-navy);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .hs-info-label {
        display: block;
        font-size: .78rem;
        color: var(--hs-muted);
    }
    .hs-info-value {
        display: block;
        font-weight: 700;
        color: var(--hs-navy-deep);
        font-size: .95rem;
    }

    /* Main nav tabs (top-level) */
    #mainTabs.nav-tabs {
        background: #fff;
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
        padding: .4rem;
        gap: .25rem;
    }
    #mainTabs.nav-tabs .nav-link {
        border: none;
        border-radius: 8px;
        color: var(--hs-muted);
        font-weight: 600;
        padding: .8rem 1.4rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    #mainTabs.nav-tabs .nav-link i {
        font-size: 1.05rem;
    }
    #mainTabs.nav-tabs .nav-link:hover {
        color: var(--hs-accent);
    }
    #mainTabs.nav-tabs .nav-item.show .nav-link,
    #mainTabs.nav-tabs .nav-link.active {
        color: var(--hs-navy);
        background: var(--hs-gold-tint);
        border-bottom: 3px solid var(--hs-gold);
    }

    /* Counselor pill-button selector */
    .counselor-tabs-wrap {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,.06);
        padding: .9rem 1rem;
        margin-bottom: 1rem;
    }
    .counselor-tabs.nav-tabs {
        border-bottom: none;
        flex-wrap: wrap;
        gap: .5rem;
    }
    .counselor-tabs.nav-tabs .nav-link {
        border: none;
        border-radius: 10px;
        color: var(--hs-muted);
        font-weight: 600;
        font-size: .9rem;
        padding: .55rem 1.1rem;
    }
    .counselor-tabs.nav-tabs .nav-link:hover {
        color: var(--hs-navy);
        background: var(--hs-gold-tint);
        border-color: transparent;
    }
    .counselor-tabs.nav-tabs .nav-item.show .nav-link,
    .counselor-tabs.nav-tabs .nav-link.active {
        color: white;
        background: var(--hs-navy-deep);
        border: none;
    }

    /* Section titles */
    .section-title {
        position: relative;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--hs-navy-deep);
        text-align: center;
        padding-bottom: 1rem;
        margin-bottom: 0;
    }
    .section-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 56px;
        height: 4px;
        border-radius: 2px;
        background: var(--hs-gold);
    }

    /* Cards */
    .card {
        border: none !important;
        border-radius: 14px !important;
        box-shadow: 0 4px 16px rgba(0,0,0,.08) !important;
        background: #fff;
    }
    .card h2 {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--hs-text);
        margin-bottom: 0;
        display: flex;
        align-items: center;
        gap: .6rem;
    }
    .card h2 i {
        color: var(--hs-navy);
        background: var(--hs-gold);
        width: 2.1rem;
        height: 2.1rem;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    /* Generate Invoice button, restyled as an outline pill */
    .btn-generate-invoice {
        background: #fff;
        border: 1.5px solid var(--hs-accent);
        color: var(--hs-accent);
        border-radius: 999px;
        font-weight: 600;
        padding: .6rem 1.3rem;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }
    .btn-generate-invoice:hover {
        background: var(--hs-accent-dark);
        border-color: var(--hs-accent-dark);
        color: #fff;
    }

    /* Warning / Termination letter buttons */
    .btn-warning-letter,
    .btn-termination-letter {
        background: #fff;
        border-radius: 999px;
        font-weight: 600;
        padding: .6rem 1.3rem;
        display: inline-flex;
        align-items: center;
        gap: .5rem;
    }
    .btn-warning-letter {
        border: 1.5px solid #b8860b;
        color: #b8860b;
    }
    .btn-warning-letter:hover {
        background: #b8860b;
        color: #fff;
    }
    .btn-termination-letter {
        border: 1.5px solid #d9455f;
        color: #d9455f;
    }
    .btn-termination-letter:hover {
        background: #d9455f;
        color: #fff;
    }

    /* Tables */
    .table {
        font-size: .88rem;
        margin-bottom: 0;
        vertical-align: middle;
    }
    .table thead.table-dark th {
        background: var(--hs-accent);
        color: #fff;
        border: none;
        font-weight: 700;
        font-size: .76rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 1;
    }
    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: #f7f7f8;
    }
    .table-hover tbody tr:hover,
    .table tbody tr:hover {
        background-color: var(--hs-gold-tint);
    }
    .table td, .table th {
        padding: .85rem .75rem;
        vertical-align: middle !important;
    }
    .table-responsive {
        border-radius: 10px;
        overflow: auto;
    }

    /* Action buttons (Disapprove / Adjust / Approve / View) */
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: #fff;
        border-radius: 999px;
        font-weight: 600;
        font-size: .78rem;
        padding: .4rem .85rem;
        border: 1.5px solid transparent;
    }
    .btn-action.btn-danger  { color: #d9455f; border-color: #f3c6cf; background: #fff; }
    .btn-action.btn-danger:hover  { background: #d9455f; color: #fff; }
    .btn-action.btn-warning { color: var(--hs-navy); border-color: #cfd2d8; background: #fff; }
    .btn-action.btn-warning:hover { background: var(--hs-gold); color: var(--hs-navy); border-color: var(--hs-gold); }
    .btn-action.btn-success { color: #1f9d55; border-color: #bfe8d0; background: #fff; }
    .btn-action.btn-success:hover { background: #1f9d55; color: #fff; }
    .btn-action.btn-outline-info { color: #2f8fd1; border-color: #bfe0f5; background: #fff; }
    .btn-action.btn-outline-info:hover { background: #2f8fd1; color: #fff; }

    /* Small screenshot-attached indicator (shown above the View button) */
    .screenshot-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2rem;
        height: 2rem;
        border-radius: 8px;
        background: var(--hs-gold-soft);
        color: var(--hs-navy);
        font-size: 1.1rem;
        cursor: pointer;
    }

    /* Client-side table pagination footer */
    .table-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding: 1rem .25rem .25rem;
        font-size: .85rem;
        color: var(--hs-muted);
    }
    .table-pagination .pg-pages {
        display: flex;
        align-items: center;
        gap: .3rem;
    }
    .table-pagination .pg-btn {
        min-width: 2.1rem;
        height: 2.1rem;
        padding: 0 .5rem;
        border-radius: 8px;
        border: 1px solid var(--hs-border);
        background: #fff;
        color: var(--hs-muted);
        font-weight: 600;
        font-size: .82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .table-pagination .pg-btn:hover:not(:disabled) {
        border-color: var(--hs-accent-dark);
        color: var(--hs-accent-dark);
    }
    .table-pagination .pg-btn.active {
        background: var(--hs-gold);
        border-color: var(--hs-gold);
        color: var(--hs-navy);
    }
    .table-pagination .pg-btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }
    .table-pagination .pg-ellipsis {
        padding: 0 .25rem;
    }
    .table-pagination select.pg-size {
        border: 1px solid var(--hs-border);
        border-radius: 8px;
        padding: .35rem .6rem;
        font-size: .82rem;
        color: var(--hs-text);
        background: #fff;
    }

    /* Status labels as pills */
    td .text-success, td .text-warning, td .text-danger,
    .text-success.mt-4, .text-warning.mt-4, .text-danger.mt-4 {
        font-weight: 600;
        padding: .2rem .6rem;
        border-radius: 999px;
        font-size: .78rem;
        display: inline-block;
    }
    td .text-success, .text-success.mt-4 { background: #e6f7ee; color: #1f9d55 !important; }
    td .text-warning, .text-warning.mt-4 { background: #fff6e0; color: #b8860b !important; }
    td .text-danger, .text-danger.mt-4   { background: #fde9e9; color: #d9455f !important; }
    small.text-danger { font-weight: 500; }

    /* Buttons */
    .btn {
        border-radius: 999px;
        font-size: .82rem;
        font-weight: 600;
        box-shadow: none;
    }
    .btn-warning {
        background-color: var(--hs-accent);
        border-color: var(--hs-accent);
        color: #fff;
    }
    .btn-warning:hover {
        background-color: var(--hs-accent-dark);
        border-color: var(--hs-accent-dark);
    }

    /* Approved / Total amount stat boxes */
    .border.border-danger {
        border: none !important;
        border-radius: 10px !important;
        background: #f5f6f8;
        color: var(--hs-text);
        font-weight: 600;
        border-left: 4px solid var(--hs-gold) !important;
    }

    /* Modals */
    .modal-content {
        border-radius: 12px;
        border: none;
    }
    .modal-header {
        border-bottom: 1px solid var(--hs-border);
    }
    .modal-footer {
        border-top: 1px solid var(--hs-border);
    }
</style>
    </head>
    <body >
   
        <div class="mt-4 m-2">
            
            <div class="hs-header">
                <div class="hs-header-brand">
                    <img class="hs-header-logo" src="{{ asset('assets/images/hs-logo-50.png') }}" alt="HS Consultants (Pvt) Ltd">
                </div>
                <div class="hs-header-info">
                    <div class="hs-info-card">
                        <span class="hs-info-icon"><i class="bi bi-calendar3"></i></span>
                        <span>
                            <span class="hs-info-label">Created Date</span>
                            <span class="hs-info-value">{{ date('F d, Y') }}</span>
                        </span>
                    </div>
                    <div class="hs-info-card">
                        <span class="hs-info-icon"><i class="bi bi-gift"></i></span>
                        <span>
                            <span class="hs-info-label">Incentive Month</span>
                            <span class="hs-info-value">{{$lastmonth}}</span>
                        </span>
                    </div>
                </div>
            </div>
    <!-- MAIN TABS -->
    <ul class="nav nav-tabs" id="mainTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active" id="incentive-tab" data-bs-toggle="tab" href="#incentive" role="tab"><i class="bi bi-person"></i> Student Registration Incentives</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="other-tab" data-bs-toggle="tab" href="#other" role="tab"><i class="bi bi-passport"></i> Student Visa Incentives</a>
      </li>
       <li class="nav-item">
        <a class="nav-link" id="public-tab" data-bs-toggle="tab" href="#public" role="tab"><i class="bi bi-mortarboard"></i> Public University Registration Incentives</a>
      </li>
    </ul>
  
    <!-- MAIN TAB CONTENT -->
    <div class="tab-content mt-3">
  
      <!-- INCENTIVES TAB -->
      <div class="tab-pane fade show active" id="incentive" role="tabpanel" aria-labelledby="incentive-tab">
        <div style="overflow:hidden">
            <div class="counselor-tabs-wrap">
            <ul class="nav nav-tabs counselor-tabs d-flex justify-content-center" role="tablist">
                @foreach($ids as $id)
                     @foreach($combo as $key => $cd_id)
                        @if($id == $cd_id['id'] && $cd_id['name'] != "Humail" && $cd_id['name'] != "Maha")
                        <li class="nav-item">
                            <a class="nav-link {{$key == 0 ? 'active' : ''}}" data-toggle="tab" href="#tabs-{{$cd_id['id']}}" role="tab" onclick="getTotal({{$cd_id['id']}})">{{ $cd_id['name'] }}</a>
                        </li>
                        @endif
                @endforeach
            @endforeach
        </ul>
            </div><!-- Tab panes -->
    <div class="tab-content">
        @foreach ($combo as $key => $item)

        <div class="tab-pane {{$key == 0 ? 'active' : ''}}" id="tabs-{{$item['id']}}" role="tabpanel">
            <div class="row">
                <div class="col-sm-12 text-center mt-4"> <h2 class="section-title">Incentive Summary For The Month Of {{$lastmonth}} | {{ $item['name']}}</h2></div>
            </div>
            <div class="row">
                <div class="col-12" >
                    <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                    
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h2><i class="bi bi-clipboard-check"></i> Registration</h2>
                        </div>
                        <div class="d-flex flex-wrap" style="gap:.6rem;">
                            <button id="gene" class="btn-generate-invoice" onclick="generateInv({{$item['id']}})"><i class="bi bi-file-earmark-arrow-up"></i> Generate Invoice <span id="genespin" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span></button>
                        </div>
                    </div>

                    <div class="table-responsive" style="height:auto">
                 
                        <table  class="table table-striped" data-paginate="10">
                            <thead class="table-dark">
                        <tr>
                            <th>Sno.</th>
                            <th class="text-center">Actions</th>
                            <th>Screen Shot</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Total Rec Amt</th>
                            <th>Booking Amount</th>
                            <th>Incentive Claim</th>
                            <th>Incentive Month Year</th>
                            <th>Country</th>
                            <th>Created Date</th>
                            <th>Reason</th>
                            <th>Adjusted Amount</th>
                            <th>Payment Date</th>
                            <th>Payment Mode</th>
                            <th>Bank</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @php
                                $visaCenterDues = 0;
                                $tot=0;
                                $sno=1;
                                $appAmn=0;
                                $claimedCount=0;
                                $appCount=0;
                                $hasIncData = false;
                                @endphp
                                @foreach($inc as $e)
                                @foreach($e as $key => $incentive)

                            @if($incentive->user->name === $item['name'])
                            @php
                            $hasIncData = true;
                            $remainingAmount = $incentive->total_fees - $incentive->payments_sum_amount;
                            $visaCenterDues += $remainingAmount;
                            $tot=$tot+$incentive->amount;
                            $claimedCount++;
                            if($incentive->status == '1'){

                                $appAmn=$appAmn+$incentive->amount;
                                $appCount++;
                            }
                            @endphp
                            <tr>
                                <td>{{$sno++}}</td>
                                <td id="{{$incentive->id}}dis" class="text-center">
                                    @if($incentive->status == '1')
                                    <div class="text-success mt-4 mb-4" >Approved</div>
                                    @elseif($incentive->adjust_status > 0)
                                    <p class="text-warning mt-4 mb-4">Adjusted</p>
                                    @else
                                    <div class="d-flex flex-row justify-content-center align-items-center" id="btnapp{{$incentive->id}}">
                                    <button class="btn-action btn-danger m-1" onclick="disapprove({{$incentive->id}})"><i class="bi bi-x-circle"></i> Disapprove</button>
                                    <button class="btn-action btn-warning m-1" data-toggle="modal" data-target="#myModal{{$incentive->id}}"><i class="bi bi-pencil"></i> Adjust</button>
                                    <button class="btn-action btn-success m-1" onclick="approve({{$incentive->id}},{{$incentive->user->id}})"><i class="bi bi-check-circle"></i> Approve</button>
                                    </div>
                                    @endif
                                </td> 
                            
                                <td class="text-center">
                                        @if($incentive->image != 'no image')
                                            <div>
                                                <span class="screenshot-icon" data-toggle="modal" data-target="#ViewModal{{$incentive->id}}"><i class="bi bi-card-image"></i></span>
                                            </div>
                                            <div><button class="btn-action btn-success mt-2" data-toggle="modal" data-target="#ViewModal{{$incentive->id}}">
                                                <i class="bi bi-eye"></i> View</button>
                                            </div>
                                                @else
                                                <div class="text-center">
                                                  {{$incentive->image}}
                                                </div>
                                                @endif
                                   
                                </td>
                                <td id="std_id{{$incentive->id}}" >{{ $incentive->enquiry->id ?? ''}}</td>
                                <td id="std_name{{$incentive->id}}">{{ optional($incentive->enquiry)->name ?? '' }}</td>
                                <td id="paym_sum{{$incentive->id}}">{{ optional($incentive->enquiry)->period_payment_total ?? 0 }}</td>
                                <td id="totl_fee{{$incentive->id}}">{{ optional($incentive->enquiry)->total_fees ?? 0 }}</td>
                                <td id="amnt{{$incentive->id}}">{{ $incentive->amount ?? 0}}</td>
                                <td id="inc_date{{$incentive->id}}">{{ $incentive->incentive_month_year ?? ''}}</td>
                                <td id="country{{$incentive->id}}">{{ $incentive->payment->country->name ?? '' }}</td>
                                <td id="claim_at{{$incentive->id}}">{{$incentive->created_at ?? ''}}</td>
                                <td >{{ optional($incentive->payment)->created_at ?? '' }}</td>
                                <td id="reason{{$incentive->id}}" class="text-center">{{ $incentive->adjust_desc ? $incentive->adjust_desc : "-" }}</td>
                                <td id="adj_amount{{$incentive->id}}" class="text-center">{{$incentive->adj_amt ? $incentive->adj_amt : "-"}}</td>
                                <td id="pay_mode{{$incentive->id}}">{{ optional($incentive->payment)->payment_mode ?? ''}}</td>
                                <td id="bank{{$incentive->id}}">{{ $incentive->payment->bank->title ?? '' }}</td>
                           
                            </tr>

                            <div class="modal fade-scale" id="myModal{{$incentive->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Adjust Incentive</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        
                                    </div>
                                    <div class="modal-body">
                                        <div class="row p-4">
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-8">
                                                <input id="adj{{$incentive->id}}" type="number" class="form-control p-4 " placeholder="Type adjusted amount here"/>
                                                <input id="desc{{$incentive->id}}" type="text" class="form-control p-4 mt-4" placeholder="Type adjustment reason here"/>

                                            </div>
                                            <div class="col-sm-2"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-success" onclick="adjust({{$incentive->id}},{{$incentive->user->id}})">Adjust Amount</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade-scale" id="ViewModal{{$incentive->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel"></h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        
                                    </div>
                                    <div class="modal-body">
                                        <div class="row p-4">
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-8">
                                            <img src="{{ asset('storage/payments/'.$incentive->image) }}" height="100%" width="100%"/></div> <div>
                                            </div>
                                            <div class="col-sm-2"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @endforeach
                            @endforeach
                            @if(!$hasIncData)
                            <tr>
                                <td colspan="16" class="text-center">No data available</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 mb-4 mr-4 d-flex justify-content-between ">
                    <p id="getId" hidden>{{$item['id']}}</p>
                    <div class="border border-danger p-4 pr-8 pl-8">Approved Amount: <span id="approveam{{$item['id']}}">{{ $appAmn}}</span></div>
                    <div class="border border-danger p-4 pr-8 pl-8"> Total Claimed Amount: {{$tot}}</div>
                </div>
                @php
                    // Eligible per-registration rate from the new policy (10000 base, 12500 when qualified).
                    // We do NOT touch the raw row amounts or the totals above; this is an extra,
                    // eligibility-aware view of the same figures.
                    $regSummaryRate = collect($registrationSummary ?? [])->firstWhere('user_id', $item['id']);
                    $isRateEligible = $regSummaryRate && (($regSummaryRate['status'] ?? '') === 'Eligible');
                    $eligibleRate = (int) ($regSummaryRate['incentive_rate'] ?? 0);
                    // Extra amount added to each registration once the higher rate is unlocked (e.g. 12500 - 10000 = 2500).
                    $rateTopUp = ($isRateEligible && $eligibleRate > 10000) ? $eligibleRate - 10000 : 0;
                    $claimedAtRate = $tot + ($claimedCount * $rateTopUp);
                    $approvedAtRate = $appAmn + ($appCount * $rateTopUp);
                @endphp
                <div class="mt-2 mb-2 mr-4">
                    @if($isRateEligible)
                        <span class="text-success" style="font-weight:600;"><i class="bi bi-check-circle"></i> Eligible &middot; rate {{ number_format($eligibleRate) }} / registration @if($rateTopUp > 0)(+{{ number_format($rateTopUp) }} each)@endif</span>
                    @else
                        <span class="text-danger" style="font-weight:600;"><i class="bi bi-exclamation-triangle"></i> Not eligible for registration incentive</span>
                    @endif
                </div>
                <div class="mb-4 mr-4 d-flex justify-content-between">
                    <div class="border border-danger p-4 pr-8 pl-8">Approved (at eligible rate): <span id="approveamRate{{$item['id']}}" data-topup="{{ $rateTopUp }}">{{ $approvedAtRate }}</span></div>
                    <div class="border border-danger p-4 pr-8 pl-8">Total Claimed (at eligible rate): {{ $claimedAtRate }}</div>
                </div>
            </div>

            </div>
            </div>

            <!-- REGISTRATION INCENTIVE SUMMARY SECTION WITH TOP-RIGHT BUTTONS -->
            <div class="row">
                <div class="col-12">
                @php
                    $regSummary = collect($registrationSummary ?? [])->firstWhere('user_id', $item['id']);
                @endphp
                @if($regSummary)
                <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap" style="gap: .75rem;">
                        <div>
                            <h2><i class="bi bi-bar-chart-line"></i> Registration Incentive Summary</h2>
                        </div>
                        <div class="d-flex align-items-center flex-wrap" style="gap: .6rem;">
                            @if($regSummary['status'] === 'Eligible')
                                <span class="badge badge-success" style="font-size:.9rem;padding:.5em .9em;"><i class="bi bi-check-circle"></i> Eligible</span>
                            @else
                                <span class="badge badge-danger" style="font-size:.9rem;padding:.5em .9em;"><i class="bi bi-exclamation-triangle"></i> Not Eligible</span>
                            @endif

                            <button class="btn-warning-letter" onclick="generateWarningLetter({{$item['id']}})"><i class="bi bi-exclamation-triangle"></i> Generate Warning Letter</button>
                            <button class="btn-termination-letter" onclick="generateTerminationLetter({{$item['id']}})"><i class="bi bi-file-earmark-x"></i> Generate Termination Warning Letter</button>
                        </div>
                    </div>
                    <div class="table-responsive" style="height:auto">
                        <table class="table table-sm table-bordered text-center mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>{{ $firstMonthLabel }} Registrations</th>
        <th>{{ $secondMonthLabel }} Registrations</th>
        <th>Total Registrations</th>
        <th>Students &#8805; 35k</th>
        <th>Students &#8805; 50k</th>
        <th>Incentive Rate</th>
        <th>Final Incentive</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    
                                  <td>{{ $regSummary['first_month_registrations'] ?? 0 }}</td>
        <td>{{ $regSummary['second_month_registrations'] ?? 0 }}</td>
        <td><strong>{{ $regSummary['total_registrations'] }}</strong></td>
        <td>{{ $regSummary['students_35k_count'] }}</td>
        <td>{{ $regSummary['students_50k_count'] }}</td>
        <td>{{ number_format($regSummary['incentive_rate']) }}</td>
        <td><strong>{{ number_format($regSummary['final_incentive']) }}</strong></td>
 
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    @if($regSummary['warning'])
                    <div class="text-danger mt-3"><i class="bi bi-exclamation-triangle"></i> This counselor does not meet the eligibility criteria for a registration incentive this period.</div>
                    @endif
                </div>
                @endif
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                         <div class="mb-4"><h2><i class="bi bi-clock-history"></i> Previous Incentive History ({{$oldIncMonthLabel}})</h2></div>
                    <div class="table-responsive" style="height:auto">
                    <table class="table table-sm table-striped" data-paginate="10">
                    <thead class="table-dark">
                         <tr>
                             <th>Sno.</th>
                             <th>Student ID</th>
                             <th>Student Name</th>
                             <th>Country</th>
                             <th>Incentive Claim</th>
                             <th>Incentive Month Year</th>
                             <th>Status</th>
                         </tr>
                    </thead>
                    <tbody>
                        @php $oldSno = 1; $hasOldInc = false; @endphp
                        @if(isset($oldInc))
                            @foreach($oldInc as $e)
                            @foreach($e as $oldIncentive)
                            @if($oldIncentive->user->name === $item['name'])
                            @php $hasOldInc = true; @endphp
                            <tr>
                                <td>{{$oldSno++}}</td>
                                <td>{{ $oldIncentive->enquiry->id ?? ''}}</td>
                                <td>{{ optional($oldIncentive->enquiry)->name ?? '' }}</td>
                                <td>{{ $oldIncentive->payment->country->name ?? '' }}</td>
                                <td>{{ $oldIncentive->amount ?? 0}}</td>
                                <td>{{ $oldIncentive->incentive_month_year ?? ''}}</td>
                                <td>
                                    @if($oldIncentive->status == '1')
                                        <span class="text-success">Approved</span>
                                    @elseif($oldIncentive->adjust_status > 0)
                                        <span class="text-warning">Adjusted</span>
                                    @else
                                        <span class="text-danger">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                            @endforeach
                            @endforeach
                        @endif
                        @if(!$hasOldInc)
                        <tr>
                            <td colspan="7" class="text-center">No data available</td>
                        </tr>
                        @endif
                    </tbody>
                    </table>
                    </div>
                     </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                         <div class="mb-4"><h2><i class="bi bi-building"></i> Visa Center</h2></div>
                    <div class="table-responsive " style="height:auto ">
                    <table  class="table table-sm" data-paginate="10">

                    <thead class="table-dark">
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
                                @php $hasVisaCenterData = false; @endphp
                                @if(isset($visaCenterEnq))
                                @foreach($visaCenterEnq as $e)
                                @foreach($e as $key => $visaCenterEnquiry)

                                @if($visaCenterEnquiry->user->name === $item['name'])
                                @php $hasVisaCenterData = true; @endphp

                                <tr>
                                     <td>{{ $visaCenterEnquiry->id }}</td>
                                     <td>{{ $visaCenterEnquiry->name }}</td>
                                     <td>{{ $visaCenterEnquiry->country->name ?? '' }}</td>
                                     <td>{{ $visaCenterEnquiry->total_fees }}</td>
                                     <td>{{ $visaCenterEnquiry->payments_sum_amount ?? 'No Payment' }}</td>
                                     <td>{{ $remainingAmount }}</td>
                                </tr>
                                @endif

                                 @endforeach
                                @endforeach
                                @endif
                                @if(!$hasVisaCenterData)
                                <tr>
                                    <td colspan="6" class="text-center">No data available</td>
                                 </tr>
                                @endif
                            </tbody>
                        </table>
                        </div>
                     </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12" >
                    <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                    <div class="mb-4"><h2><i class="bi bi-airplane"></i> Visa Grant Application Submission</h2></div>
                    <div class="table-responsive" style="height:auto">
                 
                        <table  class="table table-sm" data-paginate="10">
                            <thead class="table-dark">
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
                                 $hasVisaGrantData = false;
                             @endphp
                                 @foreach ($visaCenterGrantEnquiries as $ve)
                                 @foreach($ve as $visaCenterGrantEnquiry)
                                 @if( $visaCenterGrantEnquiry->user->id == $item['id'])
                                     @php
                                         $hasVisaGrantData = true;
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
                                     @endif
                                 @endforeach
                                 @endforeach
                             @if(!$hasVisaGrantData)
                                 <tr>
                                     <td colspan="6" class="text-center">No data available</td>
                                 </tr>
                             @endif
                        </tbody>
                       
                    </table>
                    </div>
                </div>
            </div>
            </div>
            <div class="p-4"></div>
                                
        </div>
        @endforeach
        
    </div>
    
        </div>
      </div>
  
      <!-- OTHER TABLES TAB -->
      <div class="tab-pane fade" id="other" role="tabpanel" aria-labelledby="other-tab">
        <div class="container mt-4">
            <div class="counselor-tabs-wrap">
            <ul class="nav nav-tabs counselor-tabs d-flex justify-content-center" role="tablist">
                @foreach($ids as $id)
                     @foreach($combo1 as $key => $cd_id)
                        @if($id == $cd_id['id'] && $cd_id['name'] != "Humail")
                        <li class="nav-item">
                            <a class="nav-link {{$key == 0 ? 'active' : ''}}" data-toggle="tab" href="#vtabs-{{$cd_id['id']}}" role="tab" onclick="getvTotal({{$cd_id['id']}})">{{ $cd_id['name'] }}</a>
                        </li>
                        @endif
                @endforeach
            @endforeach
        </ul>
            </div><!-- Tab panes -->
    <div class="tab-content">
        @foreach ($combo1 as $key => $item)

        <div class="tab-pane {{$key == 0 ? 'active' : ''}}" id="vtabs-{{$item['id']}}" role="tabpanel">
            <div class="row">
                <div class="col-sm-12 text-center mt-4"> <h2 class="section-title">Visa Incentive Summary For The Month Of {{$lastmonth}} | {{ $item['name']}}</h2></div>
            </div>
            <div class="row">
                <div class="col-12" >
                    <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                    
                    <div class="mb-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h2><i class="bi bi-passport"></i> Visa Grants</h2>
                        </div>
                        <div>
                        <button id="vgene" class="btn-generate-invoice" onclick="generatevInv({{$item['id']}})"><i class="bi bi-file-earmark-arrow-up"></i> Generate Invoice <span id="genespin" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span></button>

                        </div>
                    </div>

                    
                    <div class="table-responsive" style="height:auto">
                 
                        <table  class="table table-striped" data-paginate="10">
                            <thead class="table-dark">
                        <tr>
                            <th>Sno.</th>
                            <th class="text-center">Actions</th>
                            <th>Reason</th>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Booking Amount</th>
                            <th>Total Rec Amt</th>
                            <th>Incentive Claim</th>
                            <th>Incentive Month Year</th>
                            <th>Created Date</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                                @php
                                $visaCenterDues = 0;
                                $tot=0;
                                $sno=1;
                                $appAmn=0;
                                $hasVisaIncData = false;
                                @endphp
                                @foreach($visainc as $e)
                                @foreach($e as $key => $incentive)

                            @if($incentive->user->name === $item['name'])
                            @php
                            $hasVisaIncData = true;
                            $remainingAmount = $incentive->total_fees - $incentive->payments_sum_amount;
                            $visaCenterDues += $remainingAmount;
                            $tot=$tot+$incentive->amount;
                            if($incentive->status == '1'){

                                $appAmn=$appAmn+$incentive->amount;
                            }
                            @endphp
                            <tr>
                                <td>{{$sno++}}</td>
                                <td id="{{$incentive->vi_id}}dis" class="text-center">
                                    @if($incentive->status == '1')
                                    <div class="text-success mt-4 mb-4" >Approved</div>
                                    @elseif($incentive->status == '2')
                                    <div class="text-danger mt-4 mb-4" >Disapproved</div>
                                    @else
                                    <div class="d-flex flex-row justify-content-center align-items-center" id="vbtnapp{{$incentive->vi_id}}">
                                  <button class="btn-action btn-danger m-1" data-toggle="modal" data-target="#myModal{{$incentive->vi_id}}"><i class="bi bi-x-circle"></i> Disapprove</button>
                                    <button class="btn-action btn-success m-1" onclick="Visaapprove({{$incentive->vi_id}},{{$incentive->user->id}})"><i class="bi bi-check-circle"></i> Approve</button>
                                    </div>
                                    @endif
                                </td> 
                            
                                <td id="reason{{$incentive->vi_id}}" class="text-center">{{ $incentive->reason ? $incentive->reason : "-" }}</td>
                                <td id="std_id{{$incentive->vi_id}}" >{{ $incentive->enquiry->id ?? ''}}</td>
                                <td id="std_name{{$incentive->vi_id}}">{{ optional($incentive->enquiry)->name ?? '' }}</td>
                                <td id="totl_fee{{$incentive->vi_id}}">{{ optional($incentive->enquiry)->total_fees ?? 0 }}</td>
                                <td id="paym_sum{{$incentive->vi_id}}">{{ optional($incentive->enquiry)->payments_sum_amount ?? 0 }}</td>
                                <td id="amnt{{$incentive->vi_id}}">{{ $incentive->amount ?? 0}}</td>
                                <td id="inc_date{{$incentive->vi_id}}">{{ $incentive->incentive_month_year ?? ''}}</td>
                                <td id="claim_at{{$incentive->vi_id}}">{{$incentive->created_at ?? ''}}</td>
                           
                            </tr>

                            <div class="modal fade-scale" id="myModal{{$incentive->vi_id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel">Disapprove</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        
                                    </div>
                                    <div class="modal-body">
                                        <div class="row p-4">
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-8">
                                                <input id="vdesc{{$incentive->vi_id}}" type="text" class="form-control p-4 mt-4" placeholder="Type reason here"/>

                                            </div>
                                            <div class="col-sm-2"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-danger" onclick="visadisapprove({{$incentive->vi_id}})">Confirm</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal fade-scale" id="ViewModal{{$incentive->vi_id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                    <h4 class="modal-title" id="myModalLabel"></h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        
                                    </div>
                                    <div class="modal-body">
                                        <div class="row p-4">
                                            <div class="col-sm-2"></div>
                                            <div class="col-sm-8">
                                            <img src="{{ asset('storage/payments/'.$incentive->image) }}" height="100%" width="100%"/></div> <div>
                                            </div>
                                            <div class="col-sm-2"></div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @endforeach
                            @endforeach
                            @if(!$hasVisaIncData)
                            <tr>
                                <td colspan="10" class="text-center">No data available</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 mb-4 mr-4 d-flex justify-content-between ">
                    <p id="getId" hidden>{{$item['id']}}</p>
                    <div class="border border-danger p-4 pr-8 pl-8">Approved Amount: <span id="vapproveam{{$item['id']}}">{{ $appAmn}}</span></div>
                    <div class="border border-danger p-4 pr-8 pl-8"> Total Claimed Amount: {{$tot}}</div>
                </div>
            </div>
          
            </div>
            </div>
        </div>
        @endforeach
        
    </div>
        </div>
      </div>
  
      <!-- PUBLIC TABLES TAB -->
      <div class="tab-pane fade" id="public" role="tabpanel" aria-labelledby="public-tab">
          <div class=" mt-4">
              <div class="counselor-tabs-wrap">
              <ul class="nav nav-tabs counselor-tabs d-flex justify-content-center" role="tablist">
                  @foreach($ids as $id)
                  @foreach($Publiccombo as $key => $cd_id)
                  @if($id == $cd_id['id'] && $cd_id['name'] != "Humail")
                  <li class="nav-item">
                      <a class="nav-link {{$key == 0 ? 'active' : ''}}" data-toggle="tab" href="#ptabs-{{$cd_id['id']}}" role="tab" onclick="getpTotal({{$cd_id['id']}})">{{ $cd_id['name'] }}</a>
                    </li>
                    @endif
                    @endforeach
                    @endforeach
                </ul>
              </div><!-- Tab panes -->
                <div class="tab-content">
                    @foreach ($Publiccombo as $key => $item)

                    <div class="tab-pane {{$key == 0 ? 'active' : ''}}" id="ptabs-{{$item['id']}}" role="tabpanel">
                        <div class="row">
                            <div class="col-sm-12 text-center mt-4"> <h2 class="section-title">Public University Incentive Summary For The Month Of {{$lastmonth}} | {{ $item['name']}}</h2></div>
                                        </div>
                                       <div class="row">
                                           <div class="col-12" >
                                               <div class="pt-4 pr-4 pl-4 mt-4 mb-8 mr-4 ml-4 card " style="box-shadow: 0px 5px 18px #888888;">
                                                   
                                                   <div class="mb-4 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <h2><i class="bi bi-mortarboard"></i> Registrations</h2>
                                                    </div>
                                                    <div>
                                                        <button id="pgene" class="btn-generate-invoice" onclick="generatepInv({{$item['id']}})"><i class="bi bi-file-earmark-arrow-up"></i> Generate Invoice <span id="pgenespin" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span></button>

                                                    </div>
                                                </div>
                                                <div class="table-responsive" style="height:auto">
                                             
                                                    <table  class="table table-striped" data-paginate="10">
                                                        <thead class="table-dark">
                                                    <tr>
                                                        <th>Sno.</th>
                                                        <th class="text-center">Actions</th>
                                                        <th>Screen Shot</th>
                                                        <th>Reason</th>
                                                        <th>Adjusted Amount</th>
                                                        <th>Student ID</th>
                                                        <th>Student Name</th>
                                                        <th>Booking Amount</th>
                                                        <th>Total Rec Amt</th>
                                                        <th>Country</th>
                                                        <th>Incentive Claim</th>
                                                        <th>Incentive Month Year</th>
                                                        <th>Created Date</th>
                                                        <th>Payment Date</th>
                                                        <th>Payment Mode</th>
                                                        <th>Bank</th>
                                                            </tr>
                                                        </thead>
                                                        
                                                       <tbody>
    @php
        $visaCenterDues = 0;
        $totp = 0;
        $sno = 1;
        $appAmnp = 0;
        $hasPublicIncData = false;
    @endphp

        @foreach($publicIncs as $group)
            @foreach($group as $incentive)

                @if(($incentive['user']['name'] ?? '') === $item['name'])
                    @php
                        $hasPublicIncData = true;
                        $totalFees = $incentive['enquiry']['total_fees'] ?? 0;
                        $paidSum = $incentive['enquiry']['payments_sum_amount'] ?? 0;
                        $remainingAmount = $totalFees - $paidSum;
                        
                        $visaCenterDues += $remainingAmount;
                        $totp += $incentive['amount'] ?? 0;
                        
                        if(($incentive['status'] ?? '0') == '1'){
                            $appAmnp += $incentive['amount'] ?? 0;
                        }
                        
                        $incId = $incentive['id'];
                    @endphp

                    <tr>
                        <td>{{$sno++}}</td>
                        <td id="{{$incId}}dis" class="text-center">
                            @if(($incentive['status'] ?? '0') == '1')
                                <div class="text-success mt-4 mb-4">Approved</div>
                            @elseif(($incentive['adjust_status'] ?? 0) > 0)
                                <p class="text-warning mt-4 mb-4">Adjusted</p>
                            @else
                                <div class="d-flex flex-row justify-content-center align-items-center" id="btnapp{{$incId}}">
                                    <button class="btn-action btn-danger m-1" onclick="disapprove({{$incId}})"><i class="bi bi-x-circle"></i> Disapprove</button>
                                    <button class="btn-action btn-warning m-1" data-toggle="modal" data-target="#myModal{{$incId}}"><i class="bi bi-pencil"></i> Adjust</button>
                                    <button class="btn-action btn-success m-1" onclick="papprove({{$incId}},{{$incentive['user_id']}})"><i class="bi bi-check-circle"></i> Approve</button>
                                </div>
                            @endif
                        </td>

                        <td class="text-center">
                            @if(($incentive['image'] ?? 'no image') != 'no image')
                                <div><span class="screenshot-icon" data-toggle="modal" data-target="#ViewModal{{$incId}}"><i class="bi bi-card-image"></i></span></div>
                                <div><button class="btn-action btn-outline-info mt-2" data-toggle="modal" data-target="#ViewModal{{$incId}}"><i class="bi bi-eye"></i> View</button></div>
                            @else
                                <div class="text-muted small">No Image</div>
                            @endif
                        </td>

                        <td id="reason{{$incId}}">{{ $incentive['adjust_desc'] ?? "-" }}</td>
                        <td id="adj_amount{{$incId}}">{{ $incentive['adj_amt'] ? $incentive['adj_amt'] : "-" }}</td>
                        <td id="std_id{{$incId}}">{{ $incentive['enquiry_id'] ?? ''}}</td>
                        <td id="std_name{{$incId}}">{{ $incentive['enquiry']['name'] ?? '' }}</td>
                        <td id="totl_fee{{$incId}}">{{ $totalFees }}</td>
                        <td id="paym_sum{{$incId}}">{{ $paidSum }}</td>
                        <td id="country{{$incId}}">{{ $incentive['payment']['country']['name'] ?? '' }}</td>
                        <td id="amnt{{$incId}}"><strong>{{ $incentive['amount'] }}</strong></td>
                        <td id="inc_date{{$incId}}">{{ $incentive['incentive_month_year'] ?? ''}}</td>
                        <td id="claim_at{{$incId}}">{{ $incentive['created_at'] ?? ''}}</td>
                        <td>{{ $incentive['payment']['date'] ?? '' }}</td>
                        <td id="pay_mode{{$incId}}">{{ $incentive['payment']['payment_mode'] ?? ''}}</td>
                        <td id="bank{{$incId}}">{{ $incentive['payment']['bank']['title'] ?? '' }}</td>
                    </tr>
                     <div class="modal fade-scale" id="myModal{{$incentive->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel">Adjust Incentive</h4>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row p-4">
                                                                        <div class="col-sm-2"></div>
                                                                        <div class="col-sm-8">
                                                                            <input id="adj{{$incentive->id}}" type="number" class="form-control p-4 " placeholder="Type adjusted amount here"/>
                                                                            <input id="desc{{$incentive->id}}" type="text" class="form-control p-4 mt-4" placeholder="Type adjustment reason here"/>
    
                                                                        </div>
                                                                        <div class="col-sm-2"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                    <button type="button" class="btn btn-success" onclick="adjust({{$incentive->id}},{{$incentive->user->id}})">Adjust Amount</button>
                                                                </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal fade-scale" id="ViewModal{{$incentive->id}}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                <div class="modal-header">
                                                                <h4 class="modal-title" id="myModalLabel"></h4>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                                                    
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="row p-4">
                                                                        <div class="col-sm-2"></div>
                                                                        <div class="col-sm-8">
                                                                        <img src="{{ asset('storage/payments/'.$incentive->image) }}" height="100%" width="100%"/></div> <div>
                                                                        </div>
                                                                        <div class="col-sm-2"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                                </div>
                                                                </div>
                                                            </div>
                                                        </div>
                 
                @endif
            @endforeach
        @endforeach
    @if(!$hasPublicIncData)
        <tr>
            <td colspan="16" class="text-center">No data available</td>
        </tr>
    @endif
</tbody>
                                                </table>
                                            </div>
                                            <div class="mt-4 mb-4 mr-4 d-flex justify-content-between ">
                                                <p id="getId" hidden>{{$item['id']}}</p>
                                                <div class="border border-danger p-4 pr-8 pl-8">Approved Amount: <span id="papproveam{{$item['id']}}">{{ $appAmnp}}</span></div>
                                                <div class="border border-danger p-4 pr-8 pl-8"> Total Claimed Amount: {{$totp}}</div>
                                            </div>
                                        </div>
                                      
                                    </div>
                                </div>
                            </div>
                                    @endforeach
                                    
                                </div>
        </div>
    </div>
</div> <!-- end tab-content -->
</div> <!-- end container -->

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  
   <script src="https://unpkg.com/axios/dist/axios.min.js"></script>  
   <script>
        let tabid = document.getElementById("getId").innerText;
        let span = document.getElementById("approveam"+tabid).innerText;
        console.log("g",span);

    function getTotal(id){
        let span = document.getElementById("approveam"+id).innerText;
        console.log(id,"g",span += 256);
    }
    function getvTotal(id){
        let span = document.getElementById("vapproveam"+id).innerText;
        console.log(id,"g",span += 256);
    }
    function getpTotal(id){
        let el = document.getElementById("papproveam"+id);
        if (!el) return;
        console.log(id,"g",el.innerText);
    }

    function disapprove(id){
         console.log(id);
         
         axios.get('/api/admin/disaaprove/'+id)
            .then(res => { 
                console.log(res);
         $('#' + 'btnapp'+id).replaceWith('<p class="text-danger mt-4 mb-4">Disapproved</p>');

                Toastify({
                        text: "Disapproved",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "red",
                        }).showToast();
            })
            .catch(err => console.log(err));  
        }
    function visadisapprove(id){
            console.log(id,"visaDisapprove");
         
             let reason = $('#vdesc'+id).val();
        if(reason != ""){
            axios.post('/api/admin/visaIncDisaaprove/'+id,{reason:reason})
                    .then(res => { 
                        console.log(res);
                        $("[data-dismiss=modal]").trigger({ type: "click" });
                $('#' + 'vbtnapp'+id).replaceWith('<p class="text-danger mt-4 mb-4">Disapproved</p>');

                        Toastify({
                                text: "Disapproved",
                                duration: 3000,
                                destination: "https://github.com/apvarun/toastify-js",
                                newWindow: true,
                                close: true,
                                gravity: "top",
                                positionRight: true,
                                backgroundColor: "red",
                                }).showToast();
                    })
                    .catch(err => console.log(err)); 
        }else{
            var error_div =document.getElementById('am'+id);
                error_div?.parentNode?.removeChild(error_div);
        var desc = document.getElementById('vdesc'+id);
            desc.insertAdjacentHTML('afterend', '<small id=am'+id+' class="text-danger">This field is required</small>');
                
        }
                
        }
   function adjust(inc_id,uid){  

    console.log(inc_id);
    let adj_amount = $('#adj'+inc_id).val();
    let adj_desc = $('#desc'+inc_id).val();

        let std_id =$('#std_id'+inc_id).text();
        let std_name =$('#std_name'+inc_id).text();
        let booking_amt =$('#totl_fee'+inc_id).text();
        let total_amt_recv =$('#paym_sum'+inc_id).text();
        let country =$('#country'+inc_id).text();
        let inc_amt =$('#amnt'+inc_id).text();
        let inc_month_year =$('#inc_date'+inc_id).text();
        let createdat =$('#claim_at'+inc_id).text();
        let payment_mode =$('#pay_mode'+inc_id).text();
        let bank =$('#bank'+inc_id).text();

    if(adj_amount != ""){
        if(adj_desc != ""){
            
            axios.post('/api/admin/adjustInc/'+inc_id,{
                amount:adj_amount,
                desc:adj_desc,
                std_id:std_id,	
                std_name:std_name,
                booking_amt:booking_amt,
                total_amt_recv:total_amt_recv,
                country:country,
                inc_amt:inc_amt,
                inc_month_year:inc_month_year,
                createdat:createdat,
                payment_mode:payment_mode,
                bank:bank,
                uid:uid
            })
            .then(res => { 
                var am_error =document.getElementById('am'+inc_id);
                am_error?.parentNode?.removeChild(am_error); 
                var de_error =document.getElementById('de'+inc_id);
                de_error?.parentNode?.removeChild(de_error);
                console.log(res.data.status)
                $("[data-dismiss=modal]").trigger({ type: "click" });

                $('#' + 'btnapp'+inc_id).replaceWith('<p class="text-warning mt-4 mb-4">Adjusted</p>');
                $('#' + 'reason'+inc_id).text(adj_desc);
                $('#' + 'adj_amount'+inc_id).text(adj_amount);
                Toastify({
                        text: "Record has been updated",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
            })
            .catch(err => console.log(err));  
            
        }else{
            var error_div =document.getElementById('am'+inc_id);
                error_div?.parentNode?.removeChild(error_div);
                var error_handle =document.getElementById('de'+inc_id);
                error_handle?.parentNode?.removeChild(error_handle);
            var amount = document.getElementById('desc'+inc_id);
                amount.insertAdjacentHTML('afterend', '<small id=de'+inc_id+' class="text-danger">This field is required</small>');
                
        } 
    }else{
        var error_div =document.getElementById('am'+inc_id);
                error_div?.parentNode?.removeChild(error_div);
        var desc = document.getElementById('adj'+inc_id);
            desc.insertAdjacentHTML('afterend', '<small id=am'+inc_id+' class="text-danger">This field is required</small>');
                
    }
   }
   
    function approve(id,uid){
        console.log(uid , id , "ye hai data");

        let span = document.getElementById("approveam"+uid).innerText;

        console.log(span,"span");
        
        $('#' + 'btnapp'+id).replaceWith("<div class='text-success mt-4 mb-4'>Approved</div>");
        let std_id =$('#std_id'+id).text();
        let std_name =$('#std_name'+id).text();
        let booking_amt =$('#totl_fee'+id).text();
        let total_amt_recv =$('#paym_sum'+id).text();
        let country =$('#country'+id).text();
        let inc_amt =$('#amnt'+id).text();
        let inc_month_year =$('#inc_date'+id).text();
        let createdat =$('#claim_at'+id).text();
        let payment_mode =$('#pay_mode'+id).text();
        let bank =$('#bank'+id).text();
        let adj_amount =$('#adj_amount'+id).text();
        let reason =$('#reason'+id).text();

        console.log("app",span + inc_amt);
        let finalTotal=parseFloat(span) + parseFloat(inc_amt);

        $('#' + "approveam"+uid).replaceWith('<span id="approveam'+uid+'">'+finalTotal+'</span>');

        // Keep the eligibility-aware "Approved (at eligible rate)" figure in sync:
        // each newly approved registration adds its own amount plus the rate top-up.
        let rateSpan = document.getElementById("approveamRate"+uid);
        if (rateSpan) {
            let topup = parseFloat(rateSpan.dataset.topup || 0) || 0;
            rateSpan.innerText = parseFloat(rateSpan.innerText || 0) + parseFloat(inc_amt) + topup;
        }

                    console.log('chala');
                    axios.post('/api/admin/approveInc/'+id,{
                    std_id:std_id,	
                    std_name:std_name,
                    booking_amt:booking_amt,
                    total_amt_recv:total_amt_recv,
                    country:country,
                    inc_amt:inc_amt,
                    inc_month_year:inc_month_year,
                    createdat:createdat,
                    payment_mode:payment_mode,
                    bank:bank,
                    adj_amount:adj_amount,
                    reason:reason,
                    uid:uid
                    })
                        .then(res => {  
                    Toastify({
                        text: "Approved",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
            })
            .catch(err => console.log(err));  
    }
   
    function papprove(id,uid){
        console.log(uid , id , "ye hai data");

        let pspan = document.getElementById("papproveam"+uid).innerText;

        console.log(span,"span");
        
        $('#' + 'btnapp'+id).replaceWith("<div class='text-success mt-4 mb-4'>Approved</div>");
        let std_id =$('#std_id'+id).text();
        let std_name =$('#std_name'+id).text();
        let booking_amt =$('#totl_fee'+id).text();
        let total_amt_recv =$('#paym_sum'+id).text();
        let country =$('#country'+id).text();
        let inc_amt =$('#amnt'+id).text();
        let inc_month_year =$('#inc_date'+id).text();
        let createdat =$('#claim_at'+id).text();
        let payment_mode =$('#pay_mode'+id).text();
        let bank =$('#bank'+id).text();
        let adj_amount =$('#adj_amount'+id).text();
        let reason =$('#reason'+id).text();

        console.log("app",span + inc_amt);
        let pfinalTotal=parseFloat(pspan) + parseFloat(inc_amt);
        
        $('#' + "papproveam"+uid).replaceWith('<span id="papproveam'+uid+'">'+pfinalTotal+'</span>');

                    console.log('chala');
                    axios.post('/api/admin/approveInc/'+id,{
                    std_id:std_id,	
                    std_name:std_name,
                    booking_amt:booking_amt,
                    total_amt_recv:total_amt_recv,
                    country:country,
                    inc_amt:inc_amt,
                    inc_month_year:inc_month_year,
                    createdat:createdat,
                    payment_mode:payment_mode,
                    bank:bank,
                    adj_amount:adj_amount,
                    reason:reason,
                    uid:uid
                    })
                        .then(res => {  
                    Toastify({
                        text: "Approved",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
            })
            .catch(err => console.log(err));  
    }

    function Visaapprove(id,uid){
        console.log(uid,"visa APprove");
        let span = document.getElementById("vapproveam"+uid).innerText;
        $('#' + 'vbtnapp'+id).replaceWith("<div class='text-success mt-4 mb-4'>Approved</div>");
        let inc_amt =$('#amnt'+id).text();
        
        console.log("app",span + inc_amt);
        let finalTotal=parseFloat(span) + parseFloat(inc_amt);
        $('#' + "vapproveam"+uid).replaceWith('<span id="vapproveam'+uid+'">'+finalTotal+'</span>');

                    console.log('chala');
                    axios.get('/api/admin/approveVInc/'+id)
                        .then(res => { 
                    Toastify({
                        text: "Approved",
                        duration: 3000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
            })
            .catch(err => console.log(err));  
    }

    function generateWarningLetter(id){
        if(!confirm("Generate a Warning Letter for this counselor and email it to hs.mahakhan@gmail.com?")) return;
        Toastify({
            text: "Generating warning letter...",
            duration: 2000,
            gravity: "top",
            positionRight: true,
            backgroundColor: "#b8860b",
        }).showToast();
        axios.get('/api/admin/incentiveWarningLetter/'+id)
            .then(res => {
                Toastify({
                    text: (res.data && res.data.message) ? res.data.message : "Warning letter emailed",
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    positionRight: true,
                    backgroundColor: "green",
                }).showToast();
            })
            .catch(err => {
                console.log(err);
                Toastify({
                    text: "Failed to generate warning letter",
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    positionRight: true,
                    backgroundColor: "#d9455f",
                }).showToast();
            });
    }

    function generateTerminationLetter(id){
        if(!confirm("Generate a Termination Warning Letter for this counselor and email it to hs.mahakhan@gmail.com?")) return;
        Toastify({
            text: "Generating termination warning letter...",
            duration: 2000,
            gravity: "top",
            positionRight: true,
            backgroundColor: "#d9455f",
        }).showToast();
        axios.get('/api/admin/incentiveTerminationLetter/'+id)
            .then(res => {
                Toastify({
                    text: (res.data && res.data.message) ? res.data.message : "Termination warning letter emailed",
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    positionRight: true,
                    backgroundColor: "green",
                }).showToast();
            })
            .catch(err => {
                console.log(err);
                Toastify({
                    text: "Failed to generate termination warning letter",
                    duration: 4000,
                    close: true,
                    gravity: "top",
                    positionRight: true,
                    backgroundColor: "#d9455f",
                }).showToast();
            });
    }

    function generateInv(id){
        console.log("test");
        document.getElementById("gene").classList.remove('d-none');
            setTimeout(function() {
                console.log('chala');
                    axios.get('/api/admin/Incinvoice/'+id)
                        .then(res => { 
                            Toastify({
                        text: "Email sent",
                        duration: 2000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
                            console.log(res);

                        })
                    .catch(err => console.log(err));  
            }, 2000);
           
    }
    function generatevInv(id){
        console.log("test");
        document.getElementById("vgene").classList.remove('d-none');
            setTimeout(function() {
                console.log('chala');
                    axios.get('/api/admin/vIncinvoice/'+id)
                        .then(res => { 
                            Toastify({
                        text: "Email sent",
                        duration: 2000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
                            console.log(res);

                        })
                    .catch(err => console.log(err));
            }, 2000);

    }
    function generatepInv(id){
        console.log("test");
        document.getElementById("pgene").classList.remove('d-none');
            setTimeout(function() {
                console.log('chala');
                    axios.get('/api/admin/pIncinvoice/'+id)
                        .then(res => {
                            Toastify({
                        text: "Email sent",
                        duration: 2000,
                        destination: "https://github.com/apvarun/toastify-js",
                        newWindow: true,
                        close: true,
                        gravity: "top",
                        positionRight: true,
                        backgroundColor: "green",
                        }).showToast();
                            console.log(res);

                        })
                    .catch(err => console.log(err));
            }, 2000);

    }
   </script>
   <script>
    (function () {
        function buildPager(table, size) {
            var tbody = table.querySelector('tbody');
            if (!tbody) return;

            var allRows = Array.prototype.slice.call(tbody.querySelectorAll(':scope > tr'));
            var rows = allRows.filter(function (tr) {
                return !tr.querySelector('td[colspan]');
            });
            if (rows.length === 0) return;

            var wrapper = table.closest('.table-responsive') || table.parentNode;
            var footer = document.createElement('div');
            footer.className = 'table-pagination';
            wrapper.parentNode.insertBefore(footer, wrapper.nextSibling);

            var state = { page: 1, size: size };

            function totalPages() {
                return Math.max(1, Math.ceil(rows.length / state.size));
            }

            function render() {
                var pages = totalPages();
                if (state.page > pages) state.page = pages;
                var start = (state.page - 1) * state.size;
                var end = start + state.size;

                rows.forEach(function (tr, i) {
                    tr.style.display = (i >= start && i < end) ? '' : 'none';
                });

                var shownCount = Math.min(end, rows.length) - start;
                var fromCount = rows.length === 0 ? 0 : start + 1;
                var toCount = start + shownCount;

                var pageBtns = '';
                var windowSize = 1;
                for (var p = 1; p <= pages; p++) {
                    var show = p === 1 || p === pages || Math.abs(p - state.page) <= windowSize;
                    if (show) {
                        pageBtns += '<button type="button" class="pg-btn' + (p === state.page ? ' active' : '') + '" data-page="' + p + '">' + p + '</button>';
                    } else if (p === 2 || p === pages - 1) {
                        pageBtns += '<span class="pg-ellipsis">&hellip;</span>';
                    }
                }

                footer.innerHTML =
                    '<div class="pg-summary">Showing ' + fromCount + ' to ' + toCount + ' of ' + rows.length + ' entries</div>' +
                    '<div class="pg-pages">' +
                        '<button type="button" class="pg-btn pg-prev" ' + (state.page <= 1 ? 'disabled' : '') + '><i class="bi bi-chevron-left"></i></button>' +
                        pageBtns +
                        '<button type="button" class="pg-btn pg-next" ' + (state.page >= pages ? 'disabled' : '') + '><i class="bi bi-chevron-right"></i></button>' +
                    '</div>' +
                    '<div>' +
                        '<select class="pg-size">' +
                            [10, 25, 50, 100].map(function (n) {
                                return '<option value="' + n + '"' + (n === state.size ? ' selected' : '') + '>' + n + ' per page</option>';
                            }).join('') +
                        '</select>' +
                    '</div>';

                footer.querySelectorAll('.pg-btn[data-page]').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        state.page = parseInt(btn.dataset.page, 10);
                        render();
                    });
                });
                var prevBtn = footer.querySelector('.pg-prev');
                var nextBtn = footer.querySelector('.pg-next');
                if (prevBtn) prevBtn.addEventListener('click', function () { if (state.page > 1) { state.page--; render(); } });
                if (nextBtn) nextBtn.addEventListener('click', function () { if (state.page < totalPages()) { state.page++; render(); } });
                var sizeSelect = footer.querySelector('.pg-size');
                if (sizeSelect) sizeSelect.addEventListener('change', function () {
                    state.size = parseInt(sizeSelect.value, 10);
                    state.page = 1;
                    render();
                });
            }

            render();
        }

        function initAllPaginated() {
            document.querySelectorAll('table[data-paginate]').forEach(function (table) {
                if (table.dataset.pgInit) return;
                table.dataset.pgInit = '1';
                buildPager(table, parseInt(table.getAttribute('data-paginate'), 10) || 10);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initAllPaginated);
        } else {
            initAllPaginated();
        }
    })();
   </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.6.0/js/bootstrap.min.js"></script> 
<script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha384-A7FZj7v+d/sdmMqp/nOQwliLvUsJfDHW+k9Omg/a/EheAdgtzNs3hpfag6Ed950n" crossorigin="anonymous"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/tether/1.4.0/js/tether.min.js" integrity="sha384-DztdAPBWPRXSA/3eYEEUWrWCy7G5KFbe8fFjk5JAIxUYHKkDx6Qin1DkWx51bBrb" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-alpha.6/js/bootstrap.min.js" integrity="sha384-vBWWzlZJ8ea9aCX4pEW3rVHjgjt7zpkNpZk+02D9phzyeVkE+jo0ieGizqPLForn" crossorigin="anonymous"></script> 

    </body>
</html>