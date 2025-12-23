@extends('layouts.front')

@section('title', $project->title . ' - Proyek Gandes')
@section('meta_description', Str::limit(strip_tags($project->description), 160))
@section('meta_image', $project->image ? Storage::url($project->image) : asset('templates/img/logo/logo.png'))
@section('meta_keywords', 'proyek, ' . $project->title . ', gandes')
@section('content')
    <!-- details-banner-area-start -->
    <!-- breadcrumb-start -->
    <section class="breadcrumb breadcrumb_bg banner-bg-1 overlay2 ptb200">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-1">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>{{ $project->title }}</h2>
                            <p> <a href="{{ route('home.index') }}">Beranda.</a> <span></span> <a href="{{ route('home.project') }}">Proyek.</a> <span></span> Detail</p>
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
                            <img class="img-fluid w-100" src="{{ $project->image ? Storage::url($project->image) : 'https://placehold.co/800x400?text=No+Image' }}" 
                                 alt="{{ $project->title }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/800x400?text=No+Image';">
                        </div>
                        <div class="blog_details">
                            <h2>{{ $project->title }}</h2>
                            <ul class="blog-info-link mt-3 mb-4">
                                <li><a href="{{ route('home.project', ['category' => $project->category]) }}"><i class="fa fa-folder"></i> {{ $project->category }}</a></li>
                                <li><a href="#"><i class="fa fa-calendar"></i> {{ $project->project_date->translatedFormat('d F Y') }}</a></li>
                            </ul>
                            
                            <h3>Tinjauan Proyek</h3>
                            <div class="quote-wrapper">
                                <div class="quotes">
                                    {!! $project->overview !!}
                                </div>
                            </div>
                            
                            @if($project->challenge)
                            <div class="section-top-border">
                                <h3>Tantangan</h3>
                                {!! $project->challenge !!}
                            </div>
                            @endif

                            @if($project->solution)
                            <div class="section-top-border">
                                <h3>Solusi</h3>
                                {!! $project->solution !!}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                     <div class="blog_right_sidebar">
                        <aside class="single_sidebar_widget search_widget">
                            <form action="{{ route('home.project') }}" method="GET">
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
                                    <a href="{{ route('home.project', ['category' => $cat->category]) }}" class="d-flex">
                                        <p>{{ $cat->category }}</p>
                                        <p>({{ $cat->total }})</p>
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </aside>

                        <aside class="single_sidebar_widget popular_post_widget">
                            <h3 class="widget_title">Recent Project</h3>
                            @foreach($recent_projects as $post)
                            <div class="media post_item">
                                <img src="{{ $post->image ? Storage::url($post->image) : 'https://placehold.co/150x150?text=No+Image' }}" 
                                     alt="post" 
                                     style="width: 80px; height: 80px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://placehold.co/150x150?text=No+Image';">
                                <div class="media-body">
                                    @if($post->slug)
                                    <a href="{{ route('home.project-details', $post->slug) }}">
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