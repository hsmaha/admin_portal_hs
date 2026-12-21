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
                <p><strong>Respected Sir,</strong></p>
        <p>{{$emailBody}}</p><br>
        
        
        <br>
        
        Thanks,<br>
        Best Regards,<br>
        {{$udata->name." ".$udata->sur_name}} <br>
        {{
            $udata->branch_id == 1 ? 'Islamabad Branch' :
            ($udata->branch_id == 2 ? 'Lahore Branch' :
            ($udata->branch_id == 3 ? 'DHA Branch' :
            ($udata->branch_id == 4 ? 'Gulshan Branch' : '')))
        }}
    </p>
    
</td>
</tr>
<tr>
    <td style="padding: 20px;">
                <br> <p>To Approve this Leave click the Approve button below.</p>
                <div align="center">
                     <a href="https://www.hsconsultants.net/leave_approve?token={{ $token }}"
                        style="display: inline-block;
                          background-color: #160344;
                          color: #ffffff;
                          padding: 12px 24px;
                          text-decoration: none;
                          border-radius: 6px;
                          font-weight: bold;
                          font-family: Arial sans-serif;
                          font-size: 12px;">
                   Approve Leave
                </a>
              </div>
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
