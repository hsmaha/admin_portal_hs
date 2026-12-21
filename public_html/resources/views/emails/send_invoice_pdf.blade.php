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
                <p><strong>Dear  {{ $enquiry->first_name }} {{ $enquiry->last_name }},</strong></p>
                <p>We are pleased to welcome you as one of our students.
                Please carefully read and acknowledge the consent checklist below:</p><br>
                <ul style="list-style: none; padding: 1px; margin: 0;">
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ Consultants are allowed to process on student’s provided information on their behalf to initiate their university/college admission process and to process their visa application.
                    </li>
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ Any applicable application fee will be paid directly to the Institute but not to the consultants/counselor .
                    </li>
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ All tuition or academic fees will be paid directly to the university, not to the consultants/counselor.
                    </li>
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ The student is liable to pay visa fee/ insurance fee OR any other applicable fee directly to respective authority but not to the consultants/counselor.
                    </li>
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ The Student understand and take full responsibility that they will not transfer any fees to any counselor or third party. In case, consultants are not responsible for any loss or fraud.
                    </li>
                    <li style="margin-bottom: 10px; color: #292828;">
                        ✅ That it is student’s responsibility that if required any assistance for payment process, it must be paid to company’s official account or to its directors.
                     </li>
                     <li style="margin-bottom: 10px; color: #292828;">
                        ✅ That the university application fee (consultation) is non-refundable under any circumstances.
                     </li>
                     <li style="margin-bottom: 10px; color: #292828;">
                        ✅ That any banking charges incurred during the application process are non-refundable.
                     </li>
                     <li style="margin-bottom: 10px; color: #292828;">
                        ✅ That visa appointments are subject to availability and based on relevant embassy and country policies. Consultants in any case cannot guarantee a specific appointment date or visa status.
                     </li>
                     <li style="margin-bottom: 10px; color: #292828;">
                        ✅ In case of visa rejection, the visa fee is non-refundable.
                     </li>
                     <li style="margin-bottom: 10px; color: #292828;">
                        ✅ The student must read and understand the institute’s refund policy before proceeding for Tuition fee payment.
                     </li>

                  </ul>
            
                    <p>By clicking the Confirm button, I acknowledge that I have read, understood, and agreed to all the points listed in this Student Consent Agreement:</p>
                   
                    <div align="center">
                     <a href="https://www.hsconsultants.net/account_confirmation?token={{ $token }}"
                        style="display: inline-block;
                          background-color: #160344;
                          color: #ffffff;
                          padding: 12px 24px;
                          text-decoration: none;
                          border-radius: 6px;
                          font-weight: bold;
                          font-family: Arial, sans-serif;
                          font-size: 12px;">
                   Confirm Checklist
                </a>
              </div>
           
                <p>If you have any questions, contact your conselor.<br><br>

                    Thanks,<br>
                    HS Consultants (Pvt) Ltd.</p>
            </td>
        </tr>
          <tr>
            <td align="center" style="padding: 20px;">
                <div class="footer">
                    <div style="color: #575757; font-size:11px">
                        © 2025 HS Consultants (Pvt.) Ltd, All rights reserved.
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
