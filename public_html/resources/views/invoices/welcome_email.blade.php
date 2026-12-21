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
            color: #112249;
            font-weight: bold;
            text-align: center;
            font-size: 38px;
            margin-top: 50px;
            margin-bottom: 10px;
        }

        .subheading {
            text-align: center;
            font-size: 26px;
            color: #555;
            margin: 0 65px 66px 65px;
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
            width: 47px;
            margin-right: 15px;
        }

        .list-text {
            font-size: 27px;
            line-height: 1.4;
            color: #112249;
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
            font-size: 24px;
            color: white;
            margin-top: 33px;
        }
        .div-list{
            margin: 50px
        }
    </style>
</head>
<body>
    <!-- Wrapper for content -->
    <div class="wrapper">
        <!-- Header -->
        <div class="header">
            <img src="https://hsconsultants.net/images/pdf-logo.png" alt="Header" class="header-image">
        </div>

        <!-- Main Content -->
        <div class="content">
            <p class="heading">Documents Checklist:</p>
            <p class="subheading">Kindly review the checklist and ensure that all required documents are submitted as soon as possible.</p>
        </div>

        <!-- Checklist -->
        <div class="div-list">
        <table border="0">
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Academic Documents (Transcripts & Certificates)</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Passport</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Updated CV</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Letters of Recommendation</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Proof of English Proficiency</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Internship/Experience Letters (if any)</td>
            </tr>
            <tr>
                <td><img src="https://hsconsultants.net/images/check.png" alt="check" class="td-image"></td>
                <td class="list-text">Other Certification (if any)</td>
            </tr>
        </table>
        </div>
        {{-- <ul> --}}
            {{-- <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Academic Documents (Transcripts & Certificates)</span>
            </li> --}}
            {{-- <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Passport</span>
            </li>
            <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Updated CV</span>
            </li>
            <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Letters of Recommendation</span>
            </li>
            <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Proof of English Proficiency</span>
            </li>
            <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Internship/Experience Letters (if any)</span>
            </li>
            <li>
                <img src="https://hsconsultants.net/images/check.png" alt="check">
                <span class="list-text">Other Certification (if any)</span>
            </li> --}}
        {{-- </ul> --}}
    </div>

    <div class="header">
        <img alt="Graphic of a map"  src="https://hsconsultants.net/images/sa1.png" class="footer-image"/>
    </div>
    <!-- Img -->
    <div class="footer">
       
        <!-- Social Media Links -->
        <div class="social-media">
            <div class="copyright">
                Follow us on social media<br><br>
             </div>
            <a href="https://www.facebook.com/hsconsultantspvtltd"><img src="https://hsconsultants.net/images/facebook2x.png" alt="Facebook"></a>
            <a href="https://www.linkedin.com/company/hsconsultantspvtltd/posts/?feedView=all"><img src="https://hsconsultants.net/images/instagram2x.png" alt="LinkedIn"></a>
            <a href="https://www.instagram.com/hsconsultantspvtltd/"><img src="https://hsconsultants.net/images/linkedin2x.png" alt="Instagram"></a>
            <a href="https://www.youtube.com/@hsconsultants5037"><img src="https://hsconsultants.net/images/youtube2x.png" alt="YouTube"></a>
        </div>
        <!-- Img Image -->
        {{-- <img src="https://hsconsultants.net/assets/images/Img.png" alt="Img" class="Img-image"> --}}
        <!-- Copyright -->
        <div class="copyright">
            © 2024 HS Consultants (Pvt.) Ltd, All rights reserved.
        </div>
    </div>
</body>
</html>
