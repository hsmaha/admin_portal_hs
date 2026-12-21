<!DOCTYPE html>
<html lang="en">

<head>
    <title>Courses | HS Consutaltns</title>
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
</head>

<body
    class="page-courseDetails pageType-ProductPage template-pages-product-productLayout2Page smartedit-page-uid-courseDetails language-en">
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
            <ol class="breadcrumb" itemscope itemtype="http://schema.org/BreadcrumbList">
                <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                    <a itemprop="item" href="index.php"><span itemprop="name">HS Consultants</span></a>
                    <meta itemprop="position" content="1" />
                </li>
                <li itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                    <a itemprop="item" href="index.php"><span itemprop="name">Find a Course </span></a>
                    <meta itemprop="position" content="2" />
                </li>
            </ol>
        </div>
        <div class="yCmsContentSlot container-fluid">
        </div><a id="skip-to-content" tabindex="-1"></a>
        <div>
            <div class="main-content-wrapper">
                <div class="header-wrapper">
                    <div class="product-details col-xs-12 col-sm-12 col-md-8 col-lg-8">
                        <h1 class="page-title name">{{$course->title}}</h1>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 top">
                            <div class="product-details">
                                <div class="description">
                                    <div class="institute-logo">
                                        <a href="{{route('university.deatils', [$course->university->slug])}}">
                                            @if($course->university->logo != "")
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src="{{asset('uploads/university/'.$course->university->logo)}}"
                                                alt="{{$course->country->name}}" />
                                            @endif
                                        </a>
                                    </div>
                                    <div class="institute-name-wrapper">
                                        <div class="institute-name"><a
                                                href="{{route('university.deatils', [$course->university->slug])}}"
                                                title="{{optional($course->University)->title}}">{{optional($course->University)->title}}</a>
                                        </div>
                                        <div class="institute-location">{{$course->country->name}}</div>
                                        <a class="more-about"
                                            href="{{route('university.deatils', [$course->university->slug])}}"
                                            title="More about this institution">
                                            More about this institution</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 bottom">
                            <div class="yCmsContentSlot col-sm-4 col-md-4 col-lg-4 page-details-variants-select">
                                <div
                                    class="yCmsComponent yComponentWrapper page-details-variants-select-component col-xs-3 col-sm-12 col-md-12 col-lg-12">
                                    <div class="cmsimage">
                                        <img alt="" src="{{asset('assets/images/qua.png')}}">
                                    </div>
                                </div>
                                <div class="col-xs-9 col-sm-12 col-md-12 col-lg-12">

                                    <div class="product-info-label">Qualification</div>
                                    <div class="product-info-value">{{$course->qualification}}</div>
                                </div>
                            </div>
                            <div class="yCmsContentSlot col-sm-4 col-md-4 col-lg-4 page-details-variants-select">
                                <div
                                    class="yCmsComponent yComponentWrapper page-details-variants-select-component col-xs-3 col-sm-12 col-md-12 col-lg-12">
                                    <div class="cmsimage">
                                        <img alt="" src="{{asset('assets/images/nex.png')}}">
                                    </div>
                                </div>
                                <div class="col-xs-9 col-sm-12 col-md-12 col-lg-12">

                                    <div class="product-info-label">Next starting</div>
                                    <div class="product-info-value">@if(!$course->isExpired())  {{date('F d Y', strtotime($course->start_date))}} @endif
                                    </div>
                                </div>
                            </div>
                            <div class="yCmsContentSlot col-sm-4 col-md-4 col-lg-4 page-details-variants-select">
                                <div
                                    class="yCmsComponent yComponentWrapper page-details-variants-select-component col-xs-3 col-sm-12 col-md-12 col-lg-12">
                                    <div class="cmsimage">
                                        <img alt="" src="{{asset('assets/images/fee.png')}}">
                                    </div>
                                </div>
                                <div class="col-xs-9 col-sm-12 col-md-12 col-lg-12">

                                    <div class="product-info-label">Total course fee</div>
                                    <div class="product-info-value"> <a href="/pakistan/enquiry-form/" title="Contact Us">Find out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 social-share ">
                        @include('partials.sidebar-enquiry-form')
                    </div>
                </div>
                <div class="tabs clearfix js-tabs tabs-responsive">
                    <div class="course-application-criteria-wrapper">
                        <div class="course-application-inner-wrapper">
                            <div class="course-application-criteria col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 title">What do you need to
                                        apply?</div>
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 top">
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 logo-wrapper">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label">HS is facilitation centre for</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 logo">
                                                <img src="/_ui/responsive/common/images/img_px.gif" data-src=""
                                                    alt="" />
                                                <div class="yCmsContentSlot productDetailsPageSection1">
                                                    <div class="yCmsComponent productDetailsPageSection1-component">
                                                        <div class="cmsimage">
                                                            <a href="http://ieltsessentials.com/"><img alt="" src="{{asset('assets/images/ielts-logo.png')}}"></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 score-wrapper">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label">IELTS overall
                                                score needed</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 score">
                                                {{$course->ielts_score}}</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 link">
                                                <!-- <a href="#">Find an IELTS test centre</a> -->
                                                <div class="yCmsContentSlot">
                                                    <div class="yCmsComponent yComponentWrapper">
                                                        <a href="#"
                                                            title="Find an IELTS test centre" target="_blank">Find an
                                                            IELTS test centre</a></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 link-wrapper">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label">Find out more
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 link">
                                                <!-- <a href="#">About IELTS</a> -->
                                                <div class="yCmsContentSlot">
                                                    <div class="yCmsComponent yComponentWrapper">
                                                        <a href="https://takeielts.britishcouncil.org/take-ielts/what-ielts"
                                                            title="About IELTS" target="_blank">About IELTS</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 link">
                                                <!-- <a href="#">Practice and prepare </a> -->
                                                <div class="yCmsContentSlot">
                                                    <div class="yCmsComponent yComponentWrapper">
                                                        <a href="https://takeielts.britishcouncil.org/take-ielts/prepare"
                                                            title="Practice and prepare" target="_blank">Practice and
                                                            prepare</a></div>
                                                </div>
                                            </div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 link">
                                                <!-- <a href="#">Book a test </a> -->
                                                <div class="yCmsContentSlot">
                                                    <div class="yCmsComponent yComponentWrapper">
                                                        <a href="https://www.britishcouncil.pk/exam/ielts"
                                                            title="Book a test" target="_blank">Book a test</a></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 no-space body">
                                        <h2>English Requirements</h2>
                                        {!! $course->english_requirements !!}
                                    </div>
                                    @if($course->country->slug == "australia")
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 footer">
                                        CRICOS code: </span>
                                        <span class="apdtxt2">{{$course->cricos_code}}</span>
                                    </div>
                                    @endif
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 footer">
                                        Application deadline: </span>
                                        <span class="apdtxt2">This date isn't available – <a href="/pakistan/enquiry-form/" title="Connect with Admissions">Connect with Admissions</a> to get detailed information.</span>
                                    </div>
                                </div>
                                <div class="paralex">
                                    <div class="yCmsContentSlot">
                                        <div class="yCmsComponent">
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src="/medias/-60Wx60H-green-icon.png?context=bWFzdGVyfHJvb3R8NDgwN3xpbWFnZS9wbmd8aGNlL2hiZi85OTA2NDU1NTc2NjA2LnBuZ3w2ZGE4ZWNhZGQ5MzUxY2M2Mzg2ZjEzOTNkMjUxYjRkYjQ3OTEwMTVlZmY3YzQzOGExY2UyMDc5ZTJjNDA3OWRi"
                                                alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="product-details-tab-wrapper">
                        <div class="product-details-tab col-xs-12 col-sm-12 col-md-8 col-lg-8">
                            <div class="title-label">Course Details</div>
                            <p class="description">{!! $course->course_for_you !!}<p>
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 footer no-pad">
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 subject-wrapper no-pad">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label no-pad">Subject
                                                areas</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 value no-pad">
                                            {{$course->subject}}</div>
                                        </div>
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 scholarship-wrapper no-pad">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label no-pad">
                                                Scholarships available</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 value no-pad">
                                                {{$course->is_scholarship_available == 1 ? 'YES' : 'NO'}}</div>
                                        </div>
                                        <div class="col-xs-12 col-sm-4 col-md-4 col-lg-4 internship-wrapper no-pad">
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 label no-pad">
                                                Internships available</div>
                                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 value no-pad">
                                                {{$course->is_internship_available == 1 ? 'YES' : 'NO'}}</div>
                                        </div>
                                    </div>
                        </div>
                    </div>
                    <div class="course-start-date-price-wrapper">
                        <div class="course-start-date-price-inner">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 course-start-date-price">
                                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                                    
                                     <div class="title-label">
                                       Start Dates and Locations</div>
                                    <div class="fminst">
                            

All available intakes are mentioned for prior application submission. Click on the question mark for possible scholarships available.  <a href="/pakistan/enquiry-form/"
                                            title="Speak to a counsellor">Connect with Admissions</a> to get an accuratefor more details for application deadline.</div>
                                    <div style="height:100%; width: 100%;">
                                        <div id="map-canvas"></div>
                                    </div>
                                    
                                    {!! $course->next_intake_details !!}
                                      
                                </div>
                                <div class="paralex">
                                    <div class="yCmsContentSlot">
                                        <div class="yCmsComponent">
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src="/medias/-60Wx60H-blue-icon.png?context=bWFzdGVyfHJvb3R8NTI5MHxpbWFnZS9wbmd8aDc2L2g5Yi85OTA2NDU0ODU1NzEwLnBuZ3w1NGJmMzY0N2RkYWRkODBkMjYyZDM5NGY4MzY0YmYxYjZhMWI3NTViY2RhMjI5YWZkZWQzNjM1YzdmODVhMjli"
                                                alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="course-ranking-reviews-wrapper">
                        <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 course-ranking-reviews">
                            <div class="title-label col-xs-12 col-sm-12 col-md-12 col-lg-12">Ranking and reviews </div>
                            <div class="col-xs-12 col-sm-4 col-md-5 col-lg-5 ranking-wrapper">
                                <div class="label">World Ranking</div>
                                <div class="value"><span>
                                        {{$course->world_ranking}}</span>
                                    {{-- <span class="sub-text">/ 760</span> --}}
                                </div>
                                <div class="source">Source: {{$course->world_ranking_source}}</div>
                            </div>
                            <div class="col-xs-12 col-sm-4 col-md-5 col-lg-5 ranking-wrapper">
                                <div class="label">National Ranking</div>
                                <div class="value"><span>{{$course->national_rank}}</span>
                                </div>
                                <div class="source">Source: {{$course->national_ranking_source}}</div>
                            </div>
                        </div>
                    </div>
                    <div class="about-institute-wrapper">
                        <div class="about-institute-inner">
                            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 about-institute">
                                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8 institute-wrapper">
                                    <div class="title-label col-xs-12 col-sm-12 col-md-12 col-lg-12">
                                        About {{optional($course->University)->title}} </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 institute-photo">
                                        <img src="/_ui/responsive/common/images/img_px.gif"
                                            data-src="https://images1.content-gbl.com/commimg/myhotcourses/institution/profile/myhc_156360_320px.jpg"
                                            alt="University&#x20;of&#x20;Birmingham" />
                                    </div>
                                    <div class="col-xs-12 col-sm-6 col-md-6 col-lg-6 institute-details">
                                        <div class="info">
                                            {{optional($course->University)->title}} has approximately 8492
                                            international students. 147
                                            China</div>
                                        <div class="p2">
                                            IELTS is accepted at {{optional($course->University)->title}}</div>
                                        <div class="p3">
                                            <a href="{{route('university.deatils', [$course->university->slug])}}"
                                                title="More about this institution">
                                                More about this institution</a>
                                        </div>
                                        <div class="p3">
                                            <a href="{{route('courses.search', ['university' => $course->university->slug, 'destination' => $course->country->slug])}}"
                                                title="View all courses">
                                                View all courses</a>
                                        </div>
                                    </div>

                                </div>
                                <div class="paralex">
                                    <div class="yCmsContentSlot">
                                        <div class="yCmsComponent">
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src="/medias/-60Wx60H-orange-icon.png?context=bWFzdGVyfHJvb3R8MTIzODl8aW1hZ2UvcG5nfGg3ZS9oNjYvOTkwNjQ1NjQ2MTM0Mi5wbmd8ZWYyYjU4ZDNjNWY5ZDlmZjg3N2Q1ODdiZDgyNWM3ZDdjMDA4MDA0ZjUzZDgxNGMwMWNmY2YxOTZlOWYxMTNhOA"
                                                alt="" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="yCmsContentSlot">
                        <div>
                            <div class="yCmsComponent">
                            </div>
                        </div>
                    </div>
                    {{-- <div class="next-steps-outer-container">
                        <div class="row next-steps">
                            <div class="dynmcinst_pd clr">
                                <h2 class="popinst_hdr">Students who apply to {{optional($course->University)->title}}<br />
                    are also
                    interested in...</h2>
                    <div class="dynmcinst_wrp">
                        <div class="dynmcinst_lst">
                            <div class="instimg_sec">
                                <h2 class="dynmcinst_hrd">
                                    <a class="product__list--name"
                                        href="/pakistan/Categories/Birmingham-City-University/Association-of-Chartered-Certified-Accountants-Course-ACCA/p/PRG-UK-00105744"
                                        title="Association of Chartered Certified Accountants Course (ACCA)">
                                        Association of Chartered Certified Accountants Course (ACCA)</a>
                                </h2>
                                <h3 class="dynmcinst_flg">

                                    <a class="product__list--name2"
                                        href="/pakistan/universities/birmingham-city-university/iid-uk-00672/">
                                        <span class="uni_flag"
                                            title="Birmingham City University&nbsp;is based in&nbsp;United Kingdom">
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src='/_ui/responsive/common/images/Flag_GB.png'
                                                alt="United Kingdom">
                                        </span>
                                        <span class="uniname">Birmingham City University</span>
                                    </a>
                                </h3>
                                <h4 class="rnk_hdr">
                                    THE world university rank:
                                    &nbsp;801</h4>
                                <a href="/pakistan/Categories/Birmingham-City-University/Association-of-Chartered-Certified-Accountants-Course-ACCA/p/PRG-UK-00105744"
                                    class="instimg_lnk">
                                    <img alt="Association of Chartered Certified Accountants Course (ACCA)"
                                        src="/_ui/responsive/common/images/img_px.gif"
                                        data-src="https://images1.content-gbl.com/commimg/myhotcourses/institution/profile/myhc_175355_320px.jpg">
                                </a>
                            </div>
                            <div class="instdesc_sec">
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Course qualification</p>
                                    <p class="ql_val">Masters Degree (Taught)</p>
                                </div>
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Next starting</p>
                                    <p class="ql_val">31 Aug 2020</p>
                                </div>
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Total course fee</p>
                                    <p class="ql_val">
                                        Not available</p>
                                </div>
                            </div>
                        </div>
                        <div class="dynmcinst_lst">
                            <div class="instimg_sec">
                                <h2 class="dynmcinst_hrd">
                                    <a class="product__list--name"
                                        href="/pakistan/Categories/All-Accounting/Accounting/Master-of-Science-in-Professional-Accountancy/p/PRG-UK-00341849"
                                        title="Master of Science in Professional Accountancy"> Master of
                                        Science in Professional Accountancy</a>
                                </h2>
                                <h3 class="dynmcinst_flg">
                                    <a class="product__list--name2"
                                        href="/pakistan/universities/coventry-university/iid-uk-00692/">
                                        <span class="uni_flag"
                                            title="Coventry University&nbsp;is based in&nbsp;United Kingdom">
                                            <img src="/_ui/responsive/common/images/img_px.gif"
                                                data-src='/_ui/responsive/common/images/Flag_GB.png'
                                                alt="United Kingdom">
                                        </span>
                                        <span class="uniname">Coventry University</span>
                                    </a>
                                </h3>
                                <h4 class="rnk_hdr">
                                    THE world university rank:
                                    &nbsp;601</h4>
                                <a href="/pakistan/Categories/All-Accounting/Accounting/Master-of-Science-in-Professional-Accountancy/p/PRG-UK-00341849"
                                    class="instimg_lnk">
                                    <img alt="Master of Science in Professional Accountancy"
                                        src="/_ui/responsive/common/images/img_px.gif"
                                        data-src="https://images1.content-gbl.com/commimg/myhotcourses/institution/profile/myhc_233592_320px.jpg">
                                </a>
                            </div>
                            <div class="instdesc_sec">
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Course qualification</p>
                                    <p class="ql_val">Masters Degree (Taught)</p>
                                </div>
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Next starting</p>
                                    <p class="ql_val">21 Sep 2020</p>
                                </div>
                                <div class="ql_pd">
                                    <p class="ql_hrd">
                                        Total course fee</p>
                                    <p class="ql_val">
                                        GBP<span> </span>
                                        17,550<span class="tooltip-content clearfix">
                                            <span class="tooltip-icon">?</span>
                                            <span class="tooltip-text">
                                                <span>PKR&nbsp;
                                                    3,637,174</span>
                                                <span class="prclbl">Program fees are indicative only. Speak
                                                    to your HS study counsellor to get up-to-date course
                                                    prices.</span>
                                            </span>
                                        </span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}
        </div>
        </div>
        @include('partials.next-steps')
        </div>
    </main>
    </div>
    <div class="course-detail-map-wrapper hide">
        <button class="close-course-detail-map-btn">CLOSE</button>
        <div class="map-overlay"></div>
        <div id="course-detail-map" style="width:900px;height:600px;z-index:9999999;position:relative">
            <iframe id="course-detail-map-js" width="900" height="600" frameborder="0" style="border:0"
                allowfullscreen></iframe>
        </div>
    </div>
    </div>
    </div>
    </div>
    @include('partials.footer')
    </main>
    @include('partials.search-box')
    @include('partials.scripts')

</body>

</html>