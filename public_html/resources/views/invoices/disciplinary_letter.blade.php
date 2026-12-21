<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $letterType }}</title>
    <style>
        body { margin: 0; font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #333; font-size: 14px; line-height: 22px; }
        .sheet { max-width: 800px; margin: auto; padding: 32px; }
        .header { border-bottom: 3px solid #b8860b; padding-bottom: 12px; margin-bottom: 24px; }
        .header img { width: 100%; max-width: 210px; }
        .meta { margin-bottom: 18px; }
        .meta strong { display: inline-block; min-width: 110px; }
        .title { text-align: center; font-size: 19px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; margin: 26px 0; }
        table.data { width: 100%; border-collapse: collapse; margin: 16px 0; }
        table.data th, table.data td { border: 1px solid #cccccc; padding: 7px 12px; text-align: left; font-size: 13px; }
        table.data th { background: #f4f4f4; width: 55%; }
        .sign { margin-top: 46px; }
        .muted { color: #888888; font-size: 11px; margin-top: 26px; }
        .escalation { border: 1px solid #b8860b; background: #fff8e6; padding: 14px 18px; margin: 18px 0; }
        .escalation h4 { margin: 0 0 8px; font-size: 14px; text-transform: uppercase; letter-spacing: .5px; color: #8a6400; }
        .escalation ul { margin: 0; padding-left: 18px; }
        .escalation li { margin-bottom: 6px; }
    </style>
</head>

<body>
    <div class="sheet">
        <div class="header">
            <img src="https://hsconsultants.net/assets/images/hs-logo.png">
        </div>

        <div class="meta">
            <strong>Date:</strong> {{ date('F d, Y') }}<br>
            <strong>To:</strong> {{ $counselorName }}<br>
            <strong>Designation:</strong> Counselor<br>
            <strong>Subject:</strong> {{ $letterType }} &ndash; Registration Target Shortfall ({{ $period }})
        </div>

        <div class="title">{{ $letterType }}</div>

        <p>Dear {{ $counselorName }},</p>

        @if($type === 'termination')
        <p>This letter serves as a <strong>termination warning</strong> regarding your continued failure to meet the minimum student registration requirement under the company's monthly registration incentive policy.</p>
        @else
        <p>This letter serves as a <strong>formal warning</strong> regarding your failure to meet the minimum student registration requirement under the company's monthly registration incentive policy.</p>
        @endif

        <p>As per the policy, every counselor is required to complete a minimum of <strong>{{ $summary['minimum_required'] }} student registrations</strong> during each two-month evaluation period to remain eligible for the registration incentive. Your recorded performance for the period <strong>{{ $period }}</strong> is as follows:</p>

        <table class="data">
            <tr><th>{{ $summary['first_month_label'] }} Registrations</th><td>{{ $summary['first_month_registrations'] }}</td></tr>
            <tr><th>{{ $summary['second_month_label'] }} Registrations</th><td>{{ $summary['second_month_registrations'] }}</td></tr>
            <tr><th>Total Registrations</th><td>{{ $summary['total_registrations'] }}</td></tr>
            <tr><th>Minimum Required</th><td>{{ $summary['minimum_required'] }}</td></tr>
            <tr><th>Shortfall</th><td>{{ $summary['shortfall'] }}</td></tr>
            <tr><th>Students Reaching Rs. 50,000</th><td>{{ $summary['students_50k_count'] }}</td></tr>
            <tr><th>Incentive Eligibility Status</th><td>{{ $summary['status'] }}</td></tr>
        </table>

        @if($type === 'termination')
        <p>This is not the first instance of your registration numbers falling below the required threshold. You are hereby warned that if your performance does not improve to the required standard in the next evaluation period, the company will proceed with <strong>termination of your employment</strong> without further notice.</p>
        @else
        <p>You are hereby advised to improve your performance and ensure that you meet the minimum registration requirement in the next evaluation period. Failure to do so may result in further disciplinary action, including the issuance of a termination warning.</p>

        <div class="escalation">
            <h4>Escalation Timeline</h4>
            <ul>
                <li>This warning letter is based on the <strong>2-month</strong> registration evaluation period stated above.</li>
                <li><strong>After 4 months:</strong> if the counsellor fails to register <strong>10 students in 04 months</strong>, the company will reduce the salary by <strong>Rs. 25,000/-</strong> until the next 04 months.</li>
                <li><strong>After 6 months:</strong> if the shortfall continues, a <strong>termination letter</strong> will be issued.</li>
            </ul>
        </div>
        @endif

        <p>You are requested to acknowledge receipt of this letter and to meet with your line manager to discuss a performance improvement plan.</p>

        <div class="sign">
            <p>Regards,<br><br>
            _______________________<br>
            Human Resources Department<br>
            HS Consultants (Pvt) Ltd</p>
        </div>

        <p class="muted">This is a system-generated letter issued from the Monthly Incentive Portal.</p>
    </div>
</body>

</html>
