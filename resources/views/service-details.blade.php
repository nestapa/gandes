@extends('layouts.front')

@section('title', $service->title . ' - Layanan Gandes')
@section('meta_description', Str::limit(strip_tags($service->description), 160))
@section('meta_image', $service->image ? Storage::url($service->image) : asset('templates/img/logo/logo.png'))
@section('meta_keywords', 'layanan, ' . $service->title . ', gandes')

@section('content')
    <!-- details-banner-area-start -->
    <!-- breadcrumb-start -->
    <section class="breadcrumb breadcrumb_bg banner-bg-1 overlay2 ptb200">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-1">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>{{ $service->title }}</h2>
                            <p> <a href="{{ route('home.index') }}">Beranda.</a> <span></span> <a href="{{ route('home.service') }}">Layanan.</a> <span></span> Detail</p>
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
                            <img class="img-fluid w-100" src="{{ $service->image ? Storage::url($service->image) : 'https://placehold.co/800x400?text=No+Image' }}" 
                                 alt="{{ $service->title }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/800x400?text=No+Image';">
                        </div>
                        <div class="blog_details">
                            <h2>{{ $service->title }}</h2>
                            <ul class="blog-info-link mt-3 mb-4">
                                <li><a href="#"><i class="fa fa-calendar"></i> {{ $service->created_at->translatedFormat('d F Y') }}</a></li>
                            </ul>
                            
                            <h3>Ringkasan Layanan</h3>
                            <div class="quote-wrapper">
                                <div class="quotes">
                                    {!! $service->excerpt !!}
                                </div>
                            </div>
                            
                            <div class="section-top-border">
                                <h3>Detail Layanan</h3>
                                {!! $service->content !!}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                     <div class="blog_right_sidebar">
                        <aside class="single_sidebar_widget search_widget">
                            <form action="{{ route('home.service') }}" method="GET">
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

                        <aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title">Recent Service</h3>
                            @foreach($recent_services as $post)
                            <div class="media post_item">
                                <img src="{{ $post->image ? Storage::url($post->image) : 'https://placehold.co/150x150?text=No+Image' }}" 
                                     alt="post" 
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://placehold.co/150x150?text=No+Image';">
                                <div class="media-body">
                                    @if($post->slug)
                                    <a href="{{ route('home.service-details', $post->slug) }}">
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
