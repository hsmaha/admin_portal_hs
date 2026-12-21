

<header class="js-mainHeader main-header">
    <nav class="navigation navigation--top hidden-xs hidden-sm">
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <div class="nav__left js-site-logo">
                    <div class="col-xs-12 no-space yComponentWrapper">
                        <div class="yCmsContentSlot col-xs-12 no-space yComponentWrapper">
                            <div class="simple-banner-component simple-banner">
                                <a aria-label="Public Accelerator logo" href="#"><img alt="HHS Consultants, for International Education"
                                        src="{{asset('assets/images/hs-logo.png')}}"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <nav class="navigation navigation--middle js-navigation--middle">
        <div class="container-fluid">
            <div class="row desktop__nav">
                <div class="nav__left fl">
                    <div class="row">
                        <div class="hpsa-logo-block fl">
                            <div class="col-xs-12 no-space yComponentWrapper">
                                <div class="yCmsComponent col-xs-12 no-space yComponentWrapper dsk_logo">
                                    <div class="simple-banner-component simple-banner">
                                    <a aria-label="HS Consultant logo" href="{{route('home')}}"><img alt="HS Consultants, for International Education"
                                                src="{{asset('assets/images/hs-logo.png')}}"></a>
                                    </div>
                                  
                                </div><a href="#">
                                    <img src="{{asset('assets/images/hs-mobile-logo.png')}}"
                                        data-src="{{asset('assets/images/hs-mobile-logo.png')}}" class="mob_logo"
                                        alt="HS Consultantse">
                                </a>
                            </div>
                        </div>
                        <div class="col-sm-1 hidden-xs visible-sm mobile-menu">
                            <button title="Open Menu" aria-label="" class="js-toggle-sm-navigation header-menu-btn" type="button">
                                <span class="glyphicon glyphicon-align-justify"></span>
                            </button>
                        </div>
                        <div class="search_area fl" id="srchEvoke">
                            <div class="site-search js-toggle-xs-search hidden-xs">
                                <div class="yCmsComponent">
                                    <div class="ui-front">
                                        <div class="input-group">
                                            <div class="srch_bx" title="Search">
                                                <span>Search Courses or Universities...</span>
                                                <span class="glyphicon glyphicon-search srchicon"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="popular_course_source" style="display: none;">
                                        <div class="nsrpopsr nsrpopsrani">
                                        </div>
                                    </div>
                                    <input type="hidden" value="3" id="ac_minchar" />
                                    <input type="hidden" value="500" id="ac_waitTime" />
                                    <input type="hidden" value="{{route('search.course.autocomplete')}}" id="ac_autocompletUrl" />
                                </div>
                            </div>
                            <a title="Close icon" class="cls_icon" href="javascript:void(0);"><img src="{{asset('assets/_ui/responsive/common/images/close-icon.png')}}" width="16"
                                    height="16" alt="Close icon"></a>
                        </div>
                    </div>
                </div>
                <div class="nav__right md-secondary-navigation">
<ul class="nav__links nav__links--account pull-right user_area">
<li class="mob-srch-icon">
<span class="glyphicon glyphicon-search"></span>
</li>   

<li class="cht_nw">
<a title="Signup" href="/pakistan/enquiry-form/" class="service-point-btn pointer "> 
<span class="usr-icons3 chat-icon"></span> 
<span class="usr_txt">SIGNUP</span>
</a>
</li>   

<li class="bk_apn"> 
<a title="Live Chat" href="https://wa.link/06bwiv" class="service-point-btn pointer "> 
<span class="usr-icons2 calendar-icon"></span>
<span class="usr_txt">LIVE CHAT</span>   
</a>
</li>






<!--<li class="usr_ar"> 
<a href="javascript:void(0);" onclick="giveSocialPopUp('open');"><img src="../_ui/responsive/common/images/img_px.gif" data-src="/_ui/responsive/common/images/user-icon.png" width="52" height="52" alt="User profile icon"></a>
<div class="user_menu">
<span class="glyphicon glyphicon-triangle-top"></span>
<ul class="user_options">
<li class="liOffcanvas2">
<a title="Sign in or register" onclick="giveSocialPopUp('open');"> 
Sign in / Register</a>
</li>
</ul>
</div>  
</li>-->
<div id="userLoginFlag" style="display:none">N</div>
</ul>
</div>
            </div>
        </div>
        <div class="hidden-xs hidden-sm js-secondaryNavAccount collapse" id="accNavComponentDesktopOne">
            <ul class="nav__links">
            </ul>
        </div>
        <div class="hidden-xs hidden-sm js-secondaryNavCompany collapse" id="accNavComponentDesktopTwo">
            <ul class="nav__links js-nav__links">
            </ul>
        </div>
    </nav>
    <a id="skiptonavigation" tabindex="-1"></a>
    
    <ul class="mobile-structure clr">


        <li class="mob-why-study fl js-toggle-sm-navigation">
            Study Destinations</li>
        <li class="hamburger-icon fr js-toggle-sm-navigation">More <img class="ham_ic" src="{{asset('assets/images/open-menu.png')}}"
                 height="15" width="18" alt="Hamburger" />
        </li>
    </ul>
    <nav class="navigation navigation--bottom js_navigation--bottom js-enquire-offcanvas-navigation" role="navigation">
        <ul class="sticky-nav-top hidden-lg hidden-md js-sticky-user-group hidden-md hidden-lg">
            <li class="liUserSign"><a aria-label="logo" href="#"><img class="mob_nav_logo"  alt="HS Consultants, Open your world homepage"
                        src="{{asset('assets/images/hs-mobile-logo.png')}}" ></a>
                <div class="close-nav">
                    <button tabindex="0" title="Close this Menu" aria-label="Close Menu" type="button" class="js-toggle-sm-navigation btn">
                        <span class="glyphicon glyphicon-remove"></span>
                    </button>

                </div>
            </li>
        </ul>
        <div class="navigation__overflow">
            <ul data-trigger="#signedInUserOptionsToggle"
                class="nav__links nav__links--products nav__links--mobile js-userAccount-Links js-nav-collapse-body offcanvasGroup1 collapse in hidden-md hidden-lg">
            </ul>
            <ul class="nav__links nav__links--products js-offcanvas-links">

                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent">
                    <a href="{{route('home')}}">Home</a>
                    </span>
                </li>
                
                
                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                        <a href="#">Universities</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('australia_universities')}}"><img
                                                src="{{asset('assets/images/menus/study-in-australia.jpg')}}" width="262" height="193" alt="" />
                                        </a> <a href="{{route('australia_universities')}}">Australia</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('uk_universities')}}"> <img src="{{asset('assets/images/menus/study-in-uk.jpg')}}"
                                                width="262" height="193" alt="" />
                                        </a> <a href="{{route('uk_universities')}}">United Kingdom</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><span class="yCmsComponent ">
                        <a href="#"> <img src="{{asset('assets/images/menus/study-in-usa.jpg')}}" width="262" height="193" alt="" /></a>
                                        </a> <span class="yCmsComponent ">
                        <a href="#">USA</a></span></li>
                                </ul>
                            </div>
                        </div>
                        
                        
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('canada_universities')}}"> <img src="{{asset('assets/images/menus/study-in-canada.jpg')}}" width="262" height="193" alt="Study In Canada" />
                                        </a> <a href="{{route('canada_universities')}}">Canada</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        
                        
                        
                        
                    </div>
                </li>


                 <!--<li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                        <a href="#">Study Abraod</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('study-abroad',['are-you-ready-to-apply'])}}"> <img
                                                src="{{asset('assets/images/menus/study-in-australia.jpg')}}" width="262" height="193" alt="Are you ready to apply?" />
                                        </a> <a href="{{route('study-abroad',['are-you-ready-to-apply'])}}" target="">Are you ready to apply?</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('study-abroad',['study-abroad-benefits'])}}"> <img src="{{asset('assets/images/menus/study-in-uk.jpg')}}"
                                                width="262" height="193" alt="Study Abroad Benefits" />
                                        </a> <a href="{{route('study-abroad',['study-abroad-benefits'])}}" target="">Study Abroad Benefits</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('study-abroad',['step-by-step-guide-for-study-abroad'])}}"> <img
                                                src="{{asset('assets/images/menus/study-in-usa.jpg')}}" width="262" height="193" alt="Guide for Study Abroad" />
                                        </a> <a href="{{route('study-abroad',['step-by-step-guide-for-study-abroad'])}}" target="">Guide for Study Abroad</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('study-abroad',['study-abroad-intakes'])}}"> <img
                                                src="{{asset('assets/images/menus/study-in-canada.jpg')}}" width="262" height="193" alt="Study Abroad Intakes" />
                                        </a> <a href="{{route('study-abroad',['study-abroad-intakes'])}}" target="">Study Abroad Intakes</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="">Canada</a>
                                    </li>
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="">Germany</a>
                                    </li>

                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="">Malaysia</a>
                                    </li>

                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="">UAE</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </li>-->

                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                        <a href="#"> Study Destinations</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                <li class="mgmnu_img yCmsComponent nav__link--secondary">
                                    <a href="{{route('study.destinations', 'study-in-australia')}}"> 
                                        <img
                                                src="{{asset('assets/images/menus/study-in-australia.jpg')}}" width="262" height="193" alt="Study In Australia" />
                                        </a> <a href="{{route('study.destinations', 'study-in-australia')}}" target="">Australia</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary">
                                        <a href="{{route('study.destinations', 'study-in-uk')}}"> 
                                            <img src="{{asset('assets/images/menus/study-in-uk.jpg')}}"
                                                width="262" height="193" alt="Study In UK" />
                                        </a> <a href="{{route('study.destinations', 'study-in-uk')}}" target="">United Kingdom</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary">
                                        <a href="{{route('study.destinations', 'study-in-usa')}}"> <img
                                                src="{{asset('assets/images/menus/study-in-usa.jpg')}}" width="262" height="193" alt="Study In USA" />
                                        </a> <a href="{{route('study.destinations', 'study-in-usa')}}" target="">USA</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary">
                                        <a href="{{route('study.destinations', 'study-in-canada')}}">
                                         <img
                                                src="{{asset('assets/images/menus/study-in-canada.jpg')}}" width="262" height="193" alt="Study In Canada" />
                                        </a> <a href="{{route('study.destinations', 'study-in-canada')}}" target="">Canada</a></li>
                                </ul>
                            </div>
                        </div>
                        
                        
                     
                    </div>
                </li>
                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                    <a href="#"> What we do</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('what.we.do',['student-visa-assistance'])}}"> <img src="{{asset('assets/images/menus/visa-facilitation-thumb.jpg')}}"
                                                width="262" height="193" alt="Student Visa Assistance" />
                                        </a> <a href="{{route('what.we.do',['student-visa-assistance'])}}" target="">Student Visa Assistance</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('what.we.do',['course-guidance'])}}"> <img src="{{asset('assets/images/menus/course-guidance-thumb.jpg')}}"
                                                width="262" height="193" alt="Course Guidance" />
                                        </a> <a href="{{route('what.we.do',['course-guidance'])}}" target="">Course Guidance</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('what.we.do',['pre-departure-and-after-arrival'])}}"> <img src="{{asset('assets/images/menus/predeparture-thumb.jpg')}}" width="262"
                                                height="193" alt="Pre Departure & After Arrival" />
                                        </a> <a href="{{route('what.we.do',['pre-departure-and-after-arrival'])}}" target="">Pre Departure & After Arrival</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="{{route('what.we.do',['we-are-here-for-you'])}}"> We are Here for you</a>
                                    </li>

                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="{{route('what.we.do',['10-reasons-to-choose-hs-consultants'])}}"> 10 reasons to choose HS Consultants.</a>
                                    </li>

                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                        <a href="#"> Find a course</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="#"> <img src="{{asset('assets/images/choose-course-thumb.jpg')}}"
                                                width="262" height="193" alt="How to Choose a Course?" />
                                        </a> <a href="#" target="">How to Choose a Course?</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="#"> <img src="{{asset('assets/images/university-rankings-thumb.jpg')}}"
                                                width="262" height="193" alt="University Rankings" />
                                        </a> <a href="#" target="">University Rankings</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('find.courses')}}"> <img src="{{asset('assets/images/find-course-thumb.jpg')}}"
                                                width="262" height="193" alt="Find a Course" />
                                    </a> <a href="{{route('find.courses')}}" target="">Find a Course</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="#"> Find a university</a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </li>
                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                    <a href="#"> About us</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('about',['company-profile'])}}"> <img src="{{asset('assets/images/aboutimages/companyprofile-thumb.jpg')}}"
                                                width="262" height="193" alt="company-profile" />
                                        </a> <a href="{{route('about',['company-profile'])}}" target="">Company Profile</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('about',['vision'])}}"> <img src="{{asset('assets/images/aboutimages/vision-thumb.jpg')}}"
                                                width="262" height="193" alt="vision" />
                                        </a> <a href="{{route('about',['vision'])}}" target="">Vision</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('about',['director-message'])}}"> <img src="{{asset('assets/images/aboutimages/director-thumb.jpg')}}" width="262"
                                                height="193" alt="director-message" />
                                        </a> <a href="{{route('about',['director-message'])}}" target="">Director Message</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('about',['awards-certificates'])}}"> <img src="{{asset('assets/images/aboutimages/awards-thumb.jpg')}}" width="262"
                                                height="193" alt="awards-certificates" />
                                        </a> <a href="{{route('about',['awards-certificates'])}}" target="">Awards & Certificates</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent nav__link js_nav__link">
                    <a href="#"> IELTS</a>
                    </span>
                    <div class="sub__navigation js_sub__navigation col-md-3 col-lg-2">
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('ielts',['what-is-ielts-test'])}}"> <img src="{{asset('assets/images/menus/what-is-ielts-thumbnail.jpg')}}"
                                                width="262" height="193" alt="What is IELTS?" />
                                        </a> <a href="{{route('ielts',['what-is-ielts-test'])}}" target="">What is IELTS?</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('ielts',['book-my-ielts-test'])}}"> <img src="{{asset('assets/images/menus/book-your-ielts-test-thumbnail.jpg')}}"
                                                width="262" height="193" alt="Book your IELTS test" />
                                        </a> <a href="{{route('ielts',['book-my-ielts-test'])}}" target="">Book your IELTS test</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="mgmnu_img yCmsComponent nav__link--secondary"><a href="{{route('ielts',['why-take-ielts-test-with-hs'])}}"> <img src="{{asset('assets/images/menus/why-take-ielts-with-hs-thumbnail.jpg')}}"
                                                width="262" height="193" alt="Why Take IELTS with HS" />
                                        </a> <a href="{{route('ielts',['why-take-ielts-test-with-hs'])}}" target="">Why Take IELTS with HS?</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="sub-navigation-section col-md-12">
                                <ul class="sub-navigation-list ">
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="{{route('ielts',['test-with-countless-opportunities'])}}"> The IELTS Test</a>
                                    </li>
                                   
                                    <li class="yCmsComponent nav__link--secondary">
                                        <a href="{{route('ielts',['faqs'])}}"> IELTS FAQs</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>
               



                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <div class="sub__navigation js_sub__navigation col-md-12">
                        <div class="row">
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
has-title">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
has-title">
                                </ul>
                            </div>
                            <div class="sub-navigation-section col-md-3">
                                <ul class="sub-navigation-list 
has-title">
                                </ul>
                            </div>
                        </div>
                    </div>
                </li>

                <li class="auto nav__links--primary nav__links--primary-has__sub js-enquire-has-sub">
                    <span class="yCmsComponent">
                        <a href="{{route('contact')}}">Contact</a>
                    </span>
                </li>
            </ul>
        </div>
    </nav>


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
fbq('init', '350186546123223'); 
fbq('track', 'PageView');
</script>
<noscript>
<img height="1" width="1" 
src="https://www.facebook.com/tr?id=350186546123223&ev=PageView
&noscript=1"/>
</noscript>
<!-- End Facebook Pixel Code -->


</header>




<div class="bkapt clr">
<a class="clnw" href="https://wa.link/06bwiv" onclick="giveSocialPopUp('open');" title='SIGN IN'>Let's Talk </a>

<a class="bkapn" href="#" onclick="loadOpenEnquiryPopup('open');gaEventTrigger('Interaction','Mobile Enquire','Button Click')" title='ENQUIRE' >ENQUIRE</a>
</div> 