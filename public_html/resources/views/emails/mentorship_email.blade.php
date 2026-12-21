@component('mail::message')
<style>
    
    body {
        font-family: 'Times New Roman', Times, serif;
        background-color: #ffffff;
        color: #2c2c54;
    }

    .tag-box {
        display: inline-block;
        border: 2px solid #f77117ff;
        color: #f77117ff;
        padding: 6px 16px;
        border-radius: 10px;
        font-weight: bold;
        margin: 0 auto;
        text-align: center;
        font-size: 16px;
    }

    .main-heading {
        font-size: 28px;
        font-weight: bold;
        margin: 25px 0 10px;
        text-align: center;
        color: #1a1a1a;
    }

    .subtext {
        text-align: center;
        font-size: 16px;
        margin: 30px;
    }

    .subtext strong {
        color: #000;
    }

    .quiz-image {
        text-align: center;
        margin: 0 0 30px 0;
    }

    .quiz-image img {
        width: 600px;
    }

    .button-container {
        text-align: center;
        margin-top: 30px;
    }
    .footer-note {
        margin-top: 40px;
        font-size: 14px;
        text-align: center;
        color: #666;
    }
</style>


<div style="text-align: center;">
    <div ><img src="https://hsconsultants.net/assets/images/pagehead.jpg"/></div>
</div>
<p><strong>Dear {{ $name }},</strong></p><br>
Thank you for registering for the Mentorship ICE 2025 powered by HS Consultants (Pvt) Ltd<br>
<p>- Please note that final selection is based on a screening interview. <br>
- Our representative will contact you with details<br>
- On selection, you will receive a confirmation email with account details to deposit your fee.<br><br>

for more information contact sara@hsconsultants.net or 0300-0342998</p>

@endcomponent

 