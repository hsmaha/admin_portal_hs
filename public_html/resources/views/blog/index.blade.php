<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
    <title>Blog - News & Latest Articles for Studying Abroad | HS Consultants</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
    <meta name="google-signin-client_id" content="">
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="robots" content="">
    <link rel="canonical" href="">
    <link rel="amphtml" href="">
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/alpha_responsive.css')}}" />
    <link rel="stylesheet" type="text/css" media="all" href="{{asset('assets/css/addons_responsive.css')}}" />
    <script type="text/javascript" src="{{asset('assets/_ui/shared/js/analyticsmediator.js')}}"></script>
    @stack('css')
</head>

<body
    class="page-homepage pageType-ContentPage template-pages-addon--publicsectoracceleratoraddon-pages-layout-landingLayout2Page pageLabel-homepage smartedit-page-uid-homepage">
    <div class="branding-mobile hidden-md hidden-lg" style="display:none;">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 js-mobile-logo">
                </div>
            </div>
        </div>
    </div>
    <main>
        <a href="#skip-to-content" class="skiptocontent" data-role="none">text.skipToContent</a>
        <a href="#skiptonavigation" class="skiptonavigation" data-role="none">text.skipToNavigation</a>
        @include('partials.header')
        <div class="yCmsContentSlot container-fluid">
        </div><a id="skip-to-content" tabindex="-1"></a>
        <div>
            <div class="yCmsComponent banner banner__component--responsive">
                <div class="banner banner__component--responsive img-parallax">
                </div>
            </div>
            <div class="container content-landing-page blog_container">
                <div class="col-xs-12 col-sm-12 col-md-8 ">
                    <div class="yCmsContentSlot left-panel">
                        <h1>All Blogs</h1>
                        <div class="blog_contentwrap">
                            @forelse ($posts as $post)
                            <div class="blog_list--item">
                                <a class=""  href="{{route('blog.details', $post->slug)}}">
                                    <div class="blog_list--left">
                                        <img src="" data-src="" data-src-mobile="" data-src-tablet="" alt='' />
                                    </div>
                                   <a href="{{route('blog.details', $post->slug)}}"> <div class="blog_list--right">
                                         <img src="/storage/{{$post->featured_image}}" alt=""
                                                    class=" lazy-loaded" style="width: 100%;">
                                        <h3 class="blog--title">{{$post->title}}</h3>
                                        <div class="blog-description">
                                            <p>{{$post->excerpt}}</p>
                                        </div></a>
                                    </div>
                                </a>
                            </div>
                            @empty

                            @endforelse
                        </div>
                        {{$posts->links() }}

                    </div>
                </div>
                <div class="col-sm-12 col-xs-12 col-md-4 ">
                    @include('partials.sidebar-enquiry-form')
                </div>
            </div>
        </div>
        @include('partials.footer')
    </main>
    @include('partials.search-box')
    @include('partials.scripts')
</body>

</html>
