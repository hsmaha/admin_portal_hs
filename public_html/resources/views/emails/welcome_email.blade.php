<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: black; /* Darker text color */
        }
        h1, h2, h3 {
            color: black; /* Black for headings */
        }
        .content {
            font-size: 16px; /* Increase font size */
            line-height: 1.6;
            color: black; /* Black for headings */

        }
        .signature {
            margin-top: 30px;
            color: black;
        }
        .thank {
            /* margin-top: 14px; */
            color: black;
        }
        .image {
            margin-top: 20px;
            /* text-align: center; */
        }
    </style>
</head>
<body>
    <p class="thank"><b>Dear {{$name}},</b></p>
    <p class="content">
        Thank you for visiting our office today. It was a pleasure meeting you and discussing your study abroad aspirations. We are committed to helping you achieve your academic goals.<br>
        To assist with the admission process, we have attached the Admission Documents Checklist for your convenience. If you have any questions or require further assistance, feel free to reply to this email or contact us directly at {{$number}}.<br>
        You may also visit our website at <a href="https://www.hsconsultants.net" target="_blank">www.hsconsultants.net</a> for more information.<br><br>
    </p>
    <p class="thank">Thank you once again for choosing HS Consultants (Pvt) Ltd.</p>
    <div>
        <p class="signature">Best regards,</p>
        <p class="thank"><b>HS Consultants Pvt Ltd</b></p>
    </div>
    <div class="image">
        <img src="https://www.hsconsultants.net/images/signature.jpg" alt="HS Consultants Logo" style="width: 400px; height: auto;">
    </div>
</body>
</html>
