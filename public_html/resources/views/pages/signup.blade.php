<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <title>HS Consultants</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="google-signin-client_id" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="">
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/alpha_responsivesign.css')}}" />
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/addons_responsive.css')}}" />
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/style3.css')}}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/intlTelInput.min.css')}}" />
    <!-- Facebook Pixel Code -->
<script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window,document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
     fbq('init', '183145650347011'); 
    fbq('track', 'PageView');
    </script>
    <noscript>
     <img height="1" width="1" 
    src="https://www.facebook.com/tr?id=183145650347011&ev=PageView
    &noscript=1"/>
    </noscript>
    <!-- End Facebook Pixel Code -->
    <style>
        .ui.selection.dropdown .menu {
            z-index: 999;
        }
        .dd-selected,
        .dd-option,
        .dd-option-selected {
            height: 40px !important;
            max-height: 40px !important;
        }
        .dd-option{
            padding:0px !important;
        }
        .dd-option-image{
            height: 34px;
        }
        .dd-selected{
            padding:0px !important;
        }
        .dd-selected-image{
            height: 34px;
        }
    </style>
    @stack('css')
</head>

<body
    class="page-homepage pageType-ContentPage template-pages-addon--publicsectoracceleratoraddon-pages-layout-landingLayout2Page pageLabel-homepage smartedit-page-uid-homepage  language-en">
    <main>
        {{-- <div class="home-page">
            <div class="image-section"><a href="{{asset('assets/images/mobiform.jpg')}}" title="Study in USA"
                    tabindex="0"><img src="{{asset('assets/images/mobiform.jpg')}}" alt=""></a>
                <center>
                    <div class="list-header-name">
                        <div><a href="#" title="Study in USA" tabindex="0">WELCOME TO HS CONSULTANTS (PVT) LTD</a></div>
                </center>
            </div>
        </div> --}}
        <div class="row static-content-page content-page-social">
            <div>
                <div class="col-sm-12 col-md-12 col-lg-12 geo_pod_right_nav">
                    {{-- <p style="       color: #000;
    font-size: 15px;
    padding: 14px 17px;
    text-align: center;     margin: 0;">HS Consultants has successfully assisted over
                        15000+ happy students with their career prospects
                        abroad since 2003.</p> --}}
                    @include('partials.sidebar-enquiry-form-signup')
                </div>
            </div>
        </div>
        <footer class="main-footer footer">
            <div class="copyright footer__bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-4"></div>
                        <div class="copyright-text col-sm-4 center-block footer__copyright">© Copyright 2021 HS
                            Consultants</div>
                        <div class="col-xs-12 col-sm-8">
                            <div class="clearfix social-links">
                                <div class="title"></div>
                                <div class="title"></div>
                                <div class="copyright-text col-sm-4 center-block footer__copyright">Designed by <a
                                        href="http://extremetechnologies.net/" target="_blank">Extreme Technologies</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>
    @include('partials.search-box')
    @include('partials.scripts')
    <script>
        var acc = document.getElementsByClassName("accordion");
        var i;
        for (i = 0; i < acc.length; i++) {
            acc[i].addEventListener("click", function () {
                this.classList.toggle("active");
                var panel = this.nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                } else {
                    panel.style.display = "block";
                }
            });
        }
        
    </script>
    <script src='https://cdnjs.cloudflare.com/ajax/libs/gsap/3.0.5/gsap.min.js'></script>
    <script type="text/javascript" src="{{asset('assets/css/script2.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.sitekey') }}"></script>
<script>
         grecaptcha.ready(function() {
             grecaptcha.execute('{{ config('services.recaptcha.sitekey') }}', {action: 'contact'}).then(function(token) {
                if (token) {
                  document.getElementById('recaptcha').value = token;
                }
             });
         });
</script>
</body>

</html>
