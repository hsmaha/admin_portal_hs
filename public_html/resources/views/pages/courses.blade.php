<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <title>All Courses | HS Consultants</title>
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
    class="page-search pageType-ContentPage template-pages-search-searchListPage pageLabel-search  language-en">


 
    
    <div class="g-signin2" data-onsuccess="onSignIn" data-onfailure="onSignInFailure" style="display:none"></div>
    <div class="socialOverlay" style="display:none;"></div>



    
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

        <div class="yCmsContentSlot container-fluid">
        </div><a id="skip-to-content" tabindex="-1"></a>
        <div>
            <div class="row">
                <div>
                    <div class="container__full content-top clr">
                        <div class="row left-panel">
                            <div class="col-sm-12 col-md-9">
                                <div class="yCmsContentSlot search-list-page-left-refinements-slot mobile-space">
                                    <div class="yCmsComponent search-list-page-left-refinements-component">
                                        <div id="product-facet" class="col-md-12 product__facet js-product-facet">
                                            <div class="results">
                                                {{-- <h1> All Accounting courses abroad</h1> --}}
                                                <strong>{{$courses->total()}} international courses found, showing 1-10 below</strong>
                                            </div>

                                            <div class="search-available-filters">
                                                <div class="col-xs-12 col-sm-12 col-md-11 flt_wrp">

                                                    <div class="facet js-facet col-md-3">
                                                        <div class="facet__name js-facet-name">
                                                            Study Level<span class="glyphicon facet__arrow"></span>
                                                        </div>
                                                        <div class="facet__values js-facet-values js-facet-form dropdown-menu dropdown-menu-right hero12">
                                                            <ul class="facet__list js-facet-list " id="facet-list-custom">

                                                                @forelse ($study_levels as $studyLevel)
                                                                <li id="{{$studyLevel->slug}}" class="parentclass">
                                                                    <form action="#" method="get">
                                                                        <input type="hidden" name="q" value="{{request()->q}}" />
                                                                        <input type="hidden" name="study" value="{{$studyLevel->slug}}" />
                                                                        <label>
                                                                            <input type="checkbox" class="facet__list__checkbox js-facet-checkbox sr-only" @if(request()->study ==
                                                                            $studyLevel->slug) checked="checked" @endif />
                                                                            <span class="facet__list__label">
                                                                                <span class="facet__list__mark"></span>
                                                                                <span class="facet__list__text">
                                                                                    {{$studyLevel->title}}&nbsp;
                                                                                    <span class="facet__value__count"></span>
                                                                                </span>
                                                                            </span>
                                                                        </label>
                                                                    </form>
                                                                </li>
                                                                @empty

                                                                @endforelse
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="facet js-facet col-md-3">
                                                        <div class="facet__name js-facet-name">
                                                            Country<span class="glyphicon facet__arrow"></span>
                                                        </div>
                                                        <div class="facet__values js-facet-values js-facet-form dropdown-menu dropdown-menu-right hero12">
                                                            <ul class="facet__list js-facet-list " id="facet-list-custom">
                                                                @forelse ($countries as $country)


                                                                <li id="{{$country->slug}}" class="parentclass">
                                                                    <form action="#" method="get">
                                                                        <input type="hidden" name="q" value="{{request()->q}}" />
                                                                        <input type="hidden" name="study" value="{{request()->study}}" />
                                                                        <input type="hidden" name="destination" value="{{$country->slug}}" />
                                                                        {{-- <input type="hidden" name="text" value="All Accounting" /> --}}
                                                                        <label>
                                                                            <input type="checkbox" class="facet__list__checkbox js-facet-checkbox sr-only"
                                                                                @if(request()->destination == $country->slug) checked="checked" @endif />
                                                                            <span class="facet__list__label">
                                                                                <span class="facet__list__mark"></span>
                                                                                <span class="facet__list__text">
                                                                                    {{$country->name}}&nbsp;
                                                                                    <span class="facet__value__count"></span>
                                                                                </span>
                                                                            </span>
                                                                        </label>
                                                                    </form>
                                                                </li>
                                                                @empty

                                                                @endforelse
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <div class="facet js-facet col-md-3">
                                                        <div class="facet__name js-facet-name">
                                                            Institution<span class="glyphicon facet__arrow"></span>
                                                        </div>
                                                        <div class="facet__values js-facet-values js-facet-form dropdown-menu dropdown-menu-right hero12">
                                                            <ul class="facet__list js-facet-list " id="facet-list-custom">
                                                                @forelse ($universities as $university)
                                                                <li id="IID-UK-00668" class="parentclass">
                                                                    <form action="#" method="get">
                                                                        <input type="hidden" name="q" value="{{request()->q}}" />
                                                                        <input type="hidden" name="study" value="{{request()->study}}" />
                                                                        <input type="hidden" name="destination" value="{{$country->slug}}" />
                                                                        <input type="hidden" name="university" value="{{$university->slug}}" />
                                                                        <label>
                                                                            <input type="checkbox" class="facet__list__checkbox js-facet-checkbox sr-only" @if(request()->university
                                                                            == $university->slug) checked="checked" @endif />
                                                                            <span class="facet__list__label">
                                                                                <span class="facet__list__mark"></span>
                                                                                <span class="facet__list__text">
                                                                                    {{$university->title}}&nbsp;
                                                                                    <span class="facet__value__count"></span>
                                                                                </span>
                                                                            </span>
                                                                        </label>
                                                                    </form>
                                                                </li>
                                                                @empty

                                                                @endforelse
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <a href="{{route('courses.search')}}" class="moreFilter">Reset</a>
                                                </div>
                                                <div style="clear: both"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row left-panel search-result">
                            <div class="col-sm-12 col-md-9">
                                <div class="yCmsContentSlot search-list-page-right-result-list-slot mobile-space">
                                    <div class="yCmsComponent search-list-page-right-result-list-component row">
                                        <div class="product__list--wrapper">
                                            <ul class="product__listing product__list">
                                                <div id="boosted_provider_slot"></div>
                                                <input type="hidden" name="isChreq" id="isChreq" value="" />

                                                @forelse ($courses as $course)
                                                @if (!empty($course->university))

                                                <li class="product__list--item green-image-effect">
                                                    <div class="product_list-wrap">
                                                        <div class="product_left">
                                                            <a class="prdct_lnk" href="{{route('course.details',[$course->slug])}}"></a>
                                                            <div class="product_thumb_img">
                                                                @if ($course->image != null)
                                                                <img src="{{asset('assets/_ui/responsive/common/images/img_px.gif')}}"
                                                                    data-src="{{asset('assets/images/'.$course->image)}}" alt="{{$course->title}}" />
                                                                @else
                                                                <img src="{{asset('assets/_ui/responsive/common/images/img_px.gif')}}"
                                                                    data-src="{{asset('assets/images/'.$course->category->image)}}" alt="{{$course->title}}" />
                                                                @endif

                                                            </div>
                                                            <div class="prd_inner_cont">
                                                                <h2>
                                                                    <a class="product__list--name" href="#" title="{{$course->title}}">
                                                                        {{$course->title}}</a>
                                                                </h2>
                                                                <h3>
                                                                    <a class="product__list--name2" href="#">
                                                                        <span class="uni_flag"
                                                                            title="{{$course->university->title}}&nbsp;is based in&nbsp;{{$course->country->name}}">
                                                                            <img src="{{asset('assets/_ui/responsive/common/images/img_px.gif')}}"
                                                                                data-src='{{asset('assets/images/'.$course->country->flag)}}' alt="{{$course->country->name}}">
                                                                        </span>
                                                                        <span class="uniname">{{$course->university->title}}</span>
                                                                    </a>
                                                                </h3>
                                                                @if ($course->university->rank != '')
                                                                <h4>
                                                                    THE world university rank:&nbsp;{{$course->university->rank}}</h4>
                                                                @endif
                                                                <div class="prdct_vwbtns">
                                                                    <a href="{{route('course.details',[$course->slug])}}" title='View course' id="view_course">View course</a>
                                                                    <a href="{{route('university.deatils',[$course->university->slug])}}" title='View institution'
                                                                        id="view_institution">View institution</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class=right-content>
                                                            <div class="qualification">
                                                                <p>
                                                                    Course qualification</p>
                                                                <p>{{$course->qualification}}</p>
                                                            </div>
                                                            <div class="turn-around">
                                                                <p class="txt_none">
                                                                    Next starting</p>
                                                                <p>{{date('F d Y', strtotime($course->start_date))}}</p>
                                                            </div>
                                                            @if ($course->course_rank != '')
                                                            <div class="score">
                                                                <p class="txt_none">
                                                                    Course Rank</p>
                                                                <p>{{$course->course_rank}}
                                                                    <span class="tooltip-content clearfix">
                                                                        <span class="tooltip-icon">?</span>
                                                                        <span class="tooltip-text"><span>World Course Rankings</span></span>
                                                                    </span>
                                                                </p>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </li>
                                                @endif

                                                @empty

                                                @endforelse
                                            </ul>
                                            <div id="addToCartTitle" class="display-none">
                                                <div class="add-to-cart-header">
                                                    <div class="headline">
                                                        <span class="headline-text">Added to Your Shopping Cart</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pagination-bar bottom">
                                                <div class="pagination-toolbar">
                                                    <div class="helper clearfix hidden-md hidden-lg"></div>
                                                    <div class="sort-refine-bar">
                                                        <div class="row">
                                                            <div class="col-xs-12 col-sm-6 col-md-5 pagination-wrap">
                                                                <p style="float: left; margin-top: 10px;">Showing 1-10 of {{$courses->total()}} courses</p>
                                                                {{$courses->appends($_GET)}}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @include('partials.sidebar-enquiry-form')
                        @include('partials.next-steps')

                    </div>
                </div>


                <div id="pickupTitle" class="display-none">
                    <div class="pickup-header">
                        <button class="btn btn-primary back__to__storelist js-back-to-storelist hidden-xs hidden-sm hidden-md hidden-lg">
                            Back</button>
                        <span class="headline-inner">Product Availability by Store Location</span>
                    </div>
                </div>
                <div id="popup_store_pickup_form" class="display-none">
                    <div id="pickupModal">
                        <div class="pickup-component js-pickup-component">
                            <div class="find-store-display js-find-store-display">
                                <div class="store-navigation">
                                    <div class="pickup-search-product">
                                        <div class="pickup-search-bar">
                                            <form id="command" name="pickupInStoreForm" class="searchPOSForm clearfix" action="" method="post">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="locationQuery" data-id="locationForSearch"
                                                        placeholder="Enter a Town/City or Zip Code:" />
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-link" type="button" data-id="pickupstore_location_search_button">
                                                            <span class="glyphicon glyphicon-search"></span>
                                                        </button>
                                                    </span>
                                                </div>
                                                <input type="hidden" name="cartPage" data-id="atCartPage" value="" />
                                                <input type="hidden" name="entryNumber" value="" data-id="entryNumber" />
                                                <div>
                                                    <input type="hidden" name="CSRFToken" value="0ac20df4-80a6-4c03-b576-dda6af1ff0e5" />
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <ul class="pickup-store-list js-pickup-store-list">
                                        <li class="loading"><span class="glyphicon glyphicon-repeat"></span></li>
                                        <li class="loading"><span class="glyphicon glyphicon-repeat"></span></li>
                                        <li class="loading"><span class="glyphicon glyphicon-repeat"></span></li>
                                        <li class="loading"><span class="glyphicon glyphicon-repeat"></span></li>
                                        <li class="loading"><span class="glyphicon glyphicon-repeat"></span></li>
                                    </ul>
                                    <div class="store-navigation-pager">
                                        <a class="prev js-pickup-store-pager-prev" href="#"><span class="glyphicon glyphicon-chevron-left"></span> Previous</a>
                                        <a class="next js-pickup-store-pager-next" href="#">Next<span class="glyphicon glyphicon-chevron-right"></span></a>
                                        <div class="position"><span class="js-pickup-store-pager-item-from"></span>-<span class="js-pickup-store-pager-item-to"></span> from
                                            &nbsp;<span class="js-pickup-store-pager-item-all"></span> &nbsp; stores</div>
                                    </div>
                                </div>
                                <div class="display-details">
                                    <div class="store-tabs js-pickup-tabs">
                                        <div class="tabhead" aria-label="Store Details">
                                            <span class="glyphicon glyphicon-info-sign"></span>
                                        </div>
                                        <div class="tabbody">
                                            <div class="store-image">
                                                <div class="js-store-image"></div>
                                                <div class="distance js-store-formattedDistance"></div>
                                            </div>
                                            <div class="store-info">
                                                <div class="name js-store-displayName"></div>
                                                <div class="address">
                                                    <div class="js-store-line1"></div>
                                                    <div class="js-store-line2"></div>
                                                    <div class="js-store-town"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tabhead js-pickup-map-tab" aria-label="Map">
                                            <span class="glyphicon glyphicon-map-marker"></span>
                                        </div>
                                        <div class="tabbody">
                                            <div class="pickup-map js-map-canvas"></div>
                                        </div>
                                        <div class="tabhead" aria-label="Hours">
                                            <span class="glyphicon glyphicon-time"></span>
                                        </div>
                                        <div class="tabbody">
                                            <div class="store-openings">
                                                <div class="title">Hours</div>
                                                <dl class="dl-horizontal js-store-openings"></dl>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pickup-product">
                                        <div class="variants js-pickup-product-variants"></div>
                                        <div class="thumb"></div>
                                        <div class="pickup-product-info">
                                            <div class="name js-pickup-product-info"></div>
                                            <div class="price">
                                                <div class="js-pickup-product-price"></div>
                                                <div class="stock js-store-stockPickup"></div>
                                            </div>
                                        </div>
                                        <div class="action">
                                            <form id="command" data-class="add_to_cart_storepickup_form" data-id="add_to_cart_storepickup_form" action="" method="post"><input
                                                    type="hidden" class="js-store-id">
                                                <input type="hidden" class="js-store-productcode" name="productCodePost" value="" />
                                                <div class="qty-selector js-qty-selector">
                                                    <div class="input-group">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary js-qty-selector-minus" type="button"><span class="glyphicon glyphicon-minus"
                                                                    aria-hidden="true"></span></button>
                                                        </span>
                                                        <input type="text" class="form-control js-qty-selector-input" value="1" name="hiddenPickupQty">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-primary js-qty-selector-plus" type="button"><span class="glyphicon glyphicon-plus"
                                                                    aria-hidden="true"></span></button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <button class="btn btn-primary js-add-to-cart-for-pickup-popup" type="submit">Apply Now</button>
                                                <div>
                                                    <input type="hidden" name="CSRFToken" value="0ac20df4-80a6-4c03-b576-dda6af1ff0e5" />
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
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
