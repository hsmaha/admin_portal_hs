<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <title>{{$post->title}}</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="google-signin-client_id" content="">
    <meta name="keywords"
        content="education consultants in karachi, study abroad consultants in karachi, study consultants in karachi, consultants in karachi, education consultants in lahore, study abroad consultants in lahore, consultants in lahore, consultant in lahore, study consultants in lahore, education consultants in Islamabad, study abroad consultants in islamabad, consultants in islamabad, study abroad consultants
study consultants in islamabad, education consultants, educational consultants, best education consultants in Pakistan">
    <meta name="description"
        content="HS Consultants is the industry's top-rated education and study abroad consultant in Pakistan. Born in 2003, they are considered the best educational consultants.">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="">
    <link rel="amphtml" href="">
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/alpha_responsive.css')}}" />

    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/addons_responsive.css')}}" />

    <script type="text/javascript" src="{{asset('assets/_ui/shared/js/analyticsmediator.js')}}"></script>


</head>


<body
    class="page-page-000034QO pageType-ContentPage template-pages-layout-contentLayout1Page pageLabel--study-in-australia-why-study-in-australia- smartedit-page-uid-page_000034QO smartedit-page-uuid-eyJpdGVtSWQiOiJwYWdlXzAwMDAzNFFPIiwiY2F0YWxvZ0lkIjoiaWRwLXBrQ29udGVudENhdGFsb2ciLCJjYXRhbG9nVmVyc2lvbiI6Ik9ubGluZSJ9 smartedit-catalog-version-uuid-idp-pkContentCatalog/Online language-en">


    <input type="hidden" value="" id="popup_productcode" />
    <div class="loaderwrp loadingdiv" style="display:none;">
        <div class="spinner">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>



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
            <ol class="breadcrumb" itemscope>
                <li itemprop="itemListElement">
                    <a itemprop="item" href="#"><span itemprop="name">HS Consultants</span></a>
                    <meta itemprop="position" content="1" />
                </li>
                <li itemprop="itemListElement">
                    <a itemprop="item" href="#"><span itemprop="name">Blog</span></a>
                    <meta itemprop="position" content="2" />
                </li>
                <li itemprop="itemListElement">
                    <a itemprop="item" href="#"><span itemprop="name">{{$post->title}}</span></a>
                    <meta itemprop="position" content="3" />
                </li>
            </ol>
        </div>

        <div class="yCmsContentSlot container-fluid">
        </div><a id="skip-to-content" tabindex="-1"></a>
        <div>
            <div class="static_banner">
                <div class="yCmsContentSlot">
                    <div class="">
                        <div class="banner banner__component--responsive img-parallax">
                            <img src="/storage/{{ $post->featured_image }}"
                                data-src-mobile="/storage/{{ $post->featured_image }}"
                                data-src-tablet="/storage/{{ $post->featured_image }}" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="row static-content-page content-page-social">
                <div>
                    <div class="container__full content-top clearfix">
                        <div class="yCmsContentSlot left-panel">
                            <div class="yCmsComponent static-content-block">
                                <div class="content">
                                    <h1>{{$post->title}}</h1>
                                </div>
                            </div>
                            <div class="yCmsComponent static-content-block">
                                <div class="content">

                                    {!! $post->body !!}
                                    <br>

                                    <p>Ready to get started? <a href="/pakistan/enquiry-form/"><span
                                                style="color: rgb(255, 102, 0);">Book a FREE appointment</span></a> </p>

                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-4 col-lg-4 geo_pod_right_nav">
                            @include('partials.sidebar-enquiry-form')
                        </div>
                    </div>
                </div>

                @include('partials.next-steps')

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
