
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Receipt</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f7f8fa;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 20px 30px;
            text-align: center;
        }
        .content {
            margin-top:25px;
            padding: 30px;
        }
        .content h2 {
            color: #007bff;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            margin-top: 10px;
            border-collapse: collapse;
        }
        td {
            padding: 8px 0;
        }
        .footer {
            text-align: center;
            background: #f1f3f5;
            padding: 15px;
            font-size: 13px;
            color: #666;
        }
        .highlight {
            color: #007bff;
            font-weight: bold;
        }
         .banner img {
      width: 100%;
      height: auto;
      display: block;
    }
    </style>
</head>
<body>

<div class="container">
     <div style="text-align: center"><div class="banner">
      <img src="https://hsconsultants.net/assets/images/adminhead.jpg" alt="Mentorship ICE 2025 Banner">
    </div></div>
 <div class="content">
    <br><br>
        <p>Dear <strong>{{ $details['name'] }}</strong>,</p>
        <p>Thank you for registering for <strong>{{ $details['event_name'] }}</strong>. Below are your registration details:</p>

        <h2>Registration Details</h2>
        <table>
            <tr><td><strong>Registration ID:</strong></td><td>{{ $details['registration_id'] }}</td></tr>
            <tr><td><strong>Registered On:</strong></td><td>{{ $details['registered_on'] }}</td></tr>
            <tr><td><strong>Payment Status:</strong></td><td class="highlight">{{ $details['payment_status'] }}</td></tr>
        </table>

        <h2 style="margin-top:15px">Event Details</h2>
        <p><strong>Date:</strong> {{ $details['event_date'] }}</p>
        <p style="margin-top:20px;">Please keep this email as proof of registration.  
        If you have any questions, feel free to contact us at <a href="mailto:{{ $details['support_email'] }}">{{ $details['support_email'] }}</a>.</p>

        <p>We look forward to seeing you!</p>

        <p>Warm regards,<br><strong>{{ $details['organization_name'] }}</strong></p>
    </div>

    <div class="footer">
          
        &copy; {{ date('Y') }} {{ $details['organization_name'] }}. All rights reserved.
    </div>
</div>

</body>
</html>