@component('mail::message')
<style>
    
    body {
        font-family: 'Times New Roman', Times, serif;
        background-color: #ffffff;
        color:black;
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

<div style="color:black">
<div>
    <div class="w-full" ><img src="https://hsconsultants.net/assets/images/pagehead.jpg"/></div>
</div>
<p class="text-black"><strong>Dear {{ $name }},</strong></p><br>

Ready to boost your ECA profile and gain real-world exposure? Join Mentorship ICE 2025 by HS Consultants (Pvt) Ltd., a 6-day experiential program designed for A-Levels students to explore careers, develop confidence, and build a standout portfolio.<br>

What you’ll experience:<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️	Industry & NGO visits<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️	Self-exploration sessions<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️	Meet top professionals<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️	Environmental & cultural activities<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️  Final project presentation<br>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;✔️	Certificates awarded by international university reps<br>

Registration Fee: PKR 6,000<br>
(Registration fee includes, Transportation, Food, certifications and all equipment for day-to-day activities) <br>

Dates: 22–27 December 2025 | Perfect for winter break!<br>

Brochure & registration QR attached<br>
Queries: sara@hsconsultants.net<br>

Secure your spot now and make this winter count!<br>

Best Regards,<br>
HS Consultants (Pvt.) Ltd.
</div>
@endcomponent

 