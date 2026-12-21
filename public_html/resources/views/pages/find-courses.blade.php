<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<title>Find a Course to Study Abroad | HS Consultants</title>
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<meta name="google-signin-client_id" content="">
<meta name="keywords" content="">
<meta name="description" content="">
<meta name="robots" content="index,follow">
<link rel="canonical" href="">
<link rel="amphtml" href="">
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/alpha_responsive.css')}}" />
<link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/addons_responsive.css')}}" />
<script type="text/javascript" src="{{asset('assets/_ui/shared/js/analyticsmediator.js')}}"></script>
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
@stack('css')
<body
    class="page-findCoursePage pageType-ContentPage template-pages-layout-findCoursePage pageLabel--find-a-course- smartedit-page-uid-findCoursePage  language-en">
   
   
    


    
    <div class="branding-mobile hidden-md hidden-lg" style="display:none;">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 js-mobile-logo">
                </div>
            </div>
        </div>
    </div>
    <main data-currency-iso-code="PKR">
        <a href="#skip-to-content" class="skiptocontent" data-role="none">text.skipToContent</a>
        <a href="#skiptonavigation" class="skiptonavigation" data-role="none">text.skipToNavigation</a>

        @include('partials.header')

        <div class="breadcrumb-section">
            <ol class="breadcrumb" itemscope >
                <li itemprop="itemListElement" itemscope >
                    <a itemprop="item" href="#"><span itemprop="name">HS Consultants</span></a>
                    <meta itemprop="position" content="1" />
                </li>
                <li itemprop="itemListElement" itemscope >
                    <a itemprop="item" href="#"><span itemprop="name">Find a Course </span></a>
                    <meta itemprop="position" content="2" />
                </li>
            </ol>
        </div>

        <div class="yCmsContentSlot container-fluid">
        </div><a id="skip-to-content" tabindex="-1"></a>
        <div>


            <div class="container content-landing-page">
                <div class="find_course">
                    <div class="content">
                        <h1> Find a course</h1>
                    </div>
                </div>
                <div class="yCmsContentSlot">
                    @forelse ($categories as $category)


                    <div class="yCmsComponent col-xs-12 col-sm-6 col-md-4 yComponentWrapper fnd_tl">
                        <a href="{{route('courses.search', ['category' => $category->slug])}}" findCourse title="{{$category->title}}"><img
                                data-src={{asset('assets/images/'.$category->image)}} src='../../_ui/responsive/common/images/img_px.gif' alt="Accounting-370x278.jpg" /><span
                                class="image-title">{{$category->title}}</span></a></div>
                    @empty

                    @endforelse

                </div>
            </div>

        </div>
        @include('partials.footer')
    </main>
    @include('partials.search-box')
    @include('partials.scripts')
</body>

</html>
