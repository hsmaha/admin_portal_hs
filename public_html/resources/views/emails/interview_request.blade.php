<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title></title>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden;">
          <tr>
            <td align="center" style="padding: 0;">
              <img src="https://www.hsconsultants.net/images/logo/header.png" alt="HS Consultants (Pvt) Ltd." width="600" style="display:block; margin: 0 auto;" />
            </td>
          </tr>
        <tr>
            <td style="padding: 20px;">
                <p>Hi {{ $session->first_name }},</p>
            <p>Please confirm that you attended the interview preparation session with <strong>{{  $counselor->name }}</strong>.</p>
<div class="meeting-card">
    <h4>Meeting Details</h4>
    <p><strong>Session ID:</strong> {{ $dataEnc['interview_id'] }}</p>
    <p><strong>Date:</strong> {{ $data['meeting_date'] }}</p>
    <p><strong>Mode:</strong> {{ $data['meeting_mode'] }}</p>
    <p><strong>Duration:</strong> {{ $data['duration'] }} </p>
    
    <div class="description">
        <strong>Notes:</strong>
        <p>{{ $data['meeting_details'] }}</p>
    </div>
</div>
            <div style="margin: 30px 0;">
                <a href="{{ $url }}" 
                style="background-color: #4A90E2; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block;">
                Confirm Attendance
                </a>
            </div>

            {{-- <p>If the button doesn't work, copy and paste this link:</p>
            <p>{{ $url }}</p> --}}
</td>
</tr>
 
          <tr>
            <td align="center" style="padding: 20px;">
                <div class="footer">
                    <div style="color: #575757; font-size:11px">
                        © {{ now()->year }} HS Consultants (Pvt.) Ltd, All rights reserved.
                    </div>
                </div>
            </td>
          </tr>                                                                                                                                                                                                                                                                                                            
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
