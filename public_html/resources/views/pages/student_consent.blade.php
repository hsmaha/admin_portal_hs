<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

        /* General body styles */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            color: #112249;
            display: flex;
            flex-direction: column;
            
            /* min-height: 100vh; */
        }

        /* Wrapper for main content */
        .wrapper {
            flex: 1;
        }

        /* Header styling */
        .header-image {
            width: 100%;
            height: auto;
        }

        /* Content styling */
        .heading {
            /* color: #112249; */
            font-weight: bold;
            /* text-align: center; */
            /* font-size: 15px; */
            margin-top: 50px;
            margin-left: 35px;
            margin-bottom: 10px;
             display: flex;
            justify-content: space-between;
        }

        .subheading {
            margin: 54px 35px 10px 35px;
            font-weight: bold;
            /* font-size: 14px; */
            /* color: #333; */
        }
         .subheading1 {
            margin: 20px 35px 8px 35px;
            /* font-size: 14px; */
            /* color: #333; */
        }
         .subheading2 {
            margin: 0px 35px 8px 35px;
            /* font-size: 14px; */
            /* color: #333; */
        }
        /* Checklist styling */
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0 auto;
            max-width: 800px;
        }

        li {
            display: flex;
            align-items: center; /* Align image and text */
            margin-bottom: 15px;
        }

        .td-image{
            width: 27px;
            margin-right: 10px;
        }

        .list-text {
            /* font-size: 15px; */
            line-height: 1.4;
            /* color: #112249; */
            padding: 8px
        }

        /* Img styling */
        .footer {
            height: auto;
            text-align: center;
            /* margin-top: auto; */
            background-color: #333c6d; 
            padding: 50px 0;
        }

        .social-media {
            margin-bottom: 20px;
        }

        .social-media a {
            /* text-decoration: none; */
            margin: 0 10px;
            display: inline-block;
        }

        .social-media img {
            width: 43px;
            height: 43px;
        }

        .footer-image {
            width: 100%;
            height: auto;
        }

        .copyright {
            /* font-size: 15px; */
            color: white;
            margin-top: 33px;
        }
        .div-list{
            margin: 20px 25px 10px 50px;
        }
    </style>
</head>
<body>
    <!-- Wrapper for content -->
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <img src="https://hsconsultants.net/images/logo/header.png" alt="Header" class="header-image">
        </div>

        <!-- Main Content -->
        <div class="content">
            <p class="subheading" align="right">Dated: {{$date}}</p>
            <p class="subheading1" style="font-weight: bold">Dear {{$name}},</p>
        <p class="subheading2">
            Thank you for reviewing and accepting the terms outlined in the student consent form. 
            You have confirmed your understanding and acceptance of the following points:
        </p>
    </div>

        <!-- Checklist --> 
        <div class="div-list">
        <table border="0">
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Consultants are allowed to process on student’s provided information on their behalf to initiate their university/college admission process and to process their visa application.
                   </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Any applicable application fee will be paid directly to the Institute but not to the consultants/counselor .
                    </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">All tuition or academic fees will be paid directly to the university, not to the consultants/counselor.
                    </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">The student is liable to pay visa fee/ insurance fee OR any other applicable fee directly to respective authority but not to the consultants/counselor.
                    </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">The Student understand and take full responsibility that they will not transfer any fees to any counselor or third party. In case, consultants are not responsible for any loss or fraud.
                   </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">That it is student’s responsibility that if required any assistance for payment process, it must be paid to company’s official account or to its directors.
                     </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">That the university application fee (consultation) is non-refundable under any circumstances.
                    </td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">That any banking charges incurred during the application process are non-refundable.</td>
            </tr>
              <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">That visa appointments are subject to availability and based on relevant embassy and country policies. Consultants in any case cannot guarantee a specific appointment date or visa status.
                   </tr>  
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">In case of visa rejection, the visa fee is non-refundable.</tr> 
             <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">The student must read and understand the institute’s refund policy before proceeding for Tuition fee payment.
                 </td>
            </tr>
            
    </table>
</div>
<p class="subheading1">These terms were presented to you prior to submission and are now officially acknowledged as accepted by you on the above-mentioned date.Please retain this document for your records. If you have any questions or require further clarification, feel free to contact your assigned counselor or branch manager.</p>
<p class="subheading" align="center"> * This is a system generated email and does not require signature.</p>
    </div>

    {{-- <div class="header">
        <img alt="Graphic of a map"  src="https://hsconsultants.net/images/sa1.png" class="footer-image"/>
    </div> --}}
    <!-- Img -->
    <div class="footer">
       
        <div class="copyright">
            © 2025 HS Consultants (Pvt.) Ltd, All rights reserved.
        </div>
    </div>
</body>
</html>
