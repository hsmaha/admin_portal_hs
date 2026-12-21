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
    <div class="tag-box">You’re In! Let the Fun Begin</div>
</div>
<p><strong>Dear {{ $uname }},</strong></p>
<p>Thank you for registering for HS Consultants (Pvt) Ltd, QUIZ - <strong> Minute to Win It!!</strong><br>
Keep an eye on our official instgram page for updates and stay tuned for the fun to begin soon!.</p>

@endcomponent

 