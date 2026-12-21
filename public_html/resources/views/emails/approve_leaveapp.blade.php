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
                <p><strong>Dear {{$name}},</strong></p>
        <p>We are pleased to inform you that your leave request {{$day == 1 ? "for ".$date : "from ".$date }} has been approved.<br>

        Please ensure that all necessary handovers and work arrangements are completed prior to your leave period. Should there be any changes to your schedule, kindly inform your reporting manager at the earliest convenience.<br>

        Thank you for keeping us informed.</p><br>
        
        
        <br>
        
        Thanks,<br>
        Best Regards,<br>
        HS Consultants Pvt Ltd.
    </p>
    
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
