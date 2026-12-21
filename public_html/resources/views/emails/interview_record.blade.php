<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Interview Confirmation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css">
</head>
<body style="background-color:#f4f4f4; font-family:Arial, sans-serif; margin: 0; padding: 0;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e1e1e1;">
                    <tr>
                        <td align="center" style="padding: 0;">
                            <img src="https://www.hsconsultants.net/images/logo/header.png" alt="HS Consultants" width="600" style="display:block; width: 100%; height: auto;" />
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px 40px;">
                            <h2 style="color: #2d3748; border-bottom: 2px solid #4a90e2; padding-bottom: 15px; margin: 0 0 20px 0; font-size: 24px;">
                               Interview Session Confirmation
                            </h2>
                            
                            <p style="margin: 0 0 20px 0; color: #4a5568; line-height: 1.6;">
                                Hi <strong>{{ $enquiry->first_name }}</strong>, Your interview session has been successfully confirmed.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
                                <tr>
                                    <td style="padding: 10px 0; color: #718096; border-bottom: 1px solid #edf2f7;">Session ID:</td>
                                    <td style="padding: 10px 0; font-weight: bold; text-align: right; border-bottom: 1px solid #edf2f7;">#{{ $interview_id }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 10px 0; color: #718096;">Counselor:</td>
                                    <td style="padding: 10px 0; font-weight: bold; text-align: right;">{{ $counselor['name'] }}</td>
                                </tr>
                            </table>

                            <div style="padding: 15px; background-color: #f7fafc; border-radius: 5px; font-size: 13px; color: #4a5568; border-left: 4px solid #4a90e2;">
                                <strong>Verification Note:</strong> This record is stored in the HS Consultants Pvt Ltd Admin Portal. 
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>