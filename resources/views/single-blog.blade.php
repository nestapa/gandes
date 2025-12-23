@extends('layouts.front')

@section('title', $blog->title . ' - Blog Gandes')
@section('meta_description', Str::limit(strip_tags($blog->description), 160))
@section('meta_image', $blog->image ? Storage::url($blog->image) : asset('templates/img/logo/logo.png'))
@section('meta_keywords', 'blog, ' . $blog->title . ', gandes')
@section('content')
    <!-- details-banner-area-start -->
    <!-- breadcrumb-start -->
    <section class="breadcrumb breadcrumb_bg banner-bg-1 overlay2 ptb200">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-1">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>{{ $blog->title }}</h2>
                            <p> <a href="{{ route('home.index') }}">Beranda.</a> <span></span> <a href="{{ route('home.blog') }}">Blog.</a> <span></span> Detail</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->
    <!-- details-banner-area-end -->

    <!-- project-details-area-start -->
    <section class="blog_area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 posts-list">
                    <div class="single-post">
                        <div class="feature-img">
                            <img class="img-fluid" src="{{ $blog->image ? Storage::url($blog->image) : 'https://placehold.co/800x400?text=No+Image' }}" 
                                 alt="{{ $blog->title }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/800x400?text=No+Image';">
                        </div>
                        <div class="blog">
                            <h2>{{ $blog->title }}</h2>
                            <ul class="blog-info-link mt-3 mb-4">
                                <li><a href="{{ route('home.blog', ['category' => $blog->category ?? 'General']) }}"><i class="fa fa-folder"></i> {{ $blog->category ?? 'General' }}</a></li>
                                <li><a href="#"><i class="fa fa-calendar"></i> {{ $blog->created_at->format('d F Y') }}</a></li>
                            </ul>
                            
                            <div class="quote-wrapper">
                                <div class="quotes">
                                    {!! $blog->content !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                     <div class="blog_right_sidebar">
                        <aside class="single_sidebar_widget search_widget">
                            <form action="{{ route('home.blog') }}" method="GET">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control" name="q" placeholder='Search Keyword'
                                            onfocus="this.placeholder = ''"
                                            onblur="this.placeholder = 'Search Keyword'" value="{{ request('q') }}" required>
                                        <div class="input-group-append">
                                            <button class="btn" type="submit"><i class="ti-search"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <button class="button rounded-0 primary-bg text-white w-100 btn_1 boxed-btn"
                                    type="submit">Search</button>
                            </form>
                        </aside>

                        <aside class="single_sidebar_widget post_category_widget">
                            <h4 class="widget_title">Category</h4>
                            <ul class="list cat-list">
                                @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('home.blog', ['category' => $cat->category]) }}" class="d-flex">
                                        <p>{{ $cat->category }}</p>
                                        <p>({{ $cat->total }})</p>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </aside>

                        <aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title">Recent Post</h3>
                            @foreach($recent_posts as $post)
                            <div class="media post_item">
                                <img src="{{ $post->image ? Storage::url($post->image) : 'https://placehold.co/150x150?text=No+Image' }}" 
                                     alt="post" 
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://placehold.co/150x150?text=No+Image';">
                                <div class="media-body">
                                    @if($post->slug)
                                    <a href="{{ route('home.single-blog', $post->slug) }}">
                                        <h3>{{ Str::limit($post->title, 25) }}</h3>
                                    </a>
                                    @else
                                    <h3>{{ Str::limit($post->title, 25) }}</h3>
                                    @endif
                                    <p>{{ $post->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            @endforeach
                        </aside>


                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- project-details-area-end -->

    <!-- cta-area-start -->
    @include('includes.front.cta')
    <!-- cta-area-end -->


@endsection