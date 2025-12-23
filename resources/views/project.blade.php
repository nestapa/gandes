@extends('layouts.front')

@section('title', 'Proyek Kami - ' . ($companyProfile->header_title ?? 'Gandes'))
@section('meta_description', 'Lihat portfolio proyek yang telah kami kerjakan. Kualitas dan kepercayaan adalah prioritas kami.')
@section('meta_keywords', 'proyek konstruksi, portfolio, hasil karya, bangunan, gedung')

@section('content')
    <!-- breadcrumb-start -->
    <section class="breadcrumb breadcrumb_bg banner-bg-1 overlay2 ptb200">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-1">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>Proyek Kami</h2>
                            <p> <a href="{{ route('home.index') }}">Beranda.</a> <span></span> Proyek</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->

    <!-- main-project-area-start -->
    <div class="main-project-area section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-5 mb-lg-0">
                    <div class="row">
                        @forelse($projects as $project)
                        <div class="col-xl-6 col-md-6">
                            <div class="single-project">
                                <div class="project-thumb">
                                    <img src="{{ $project->image ? Storage::url($project->image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                                         alt="{{ $project->title }}" 
                                         style="width: 100%; height: 250px; object-fit: cover;"
                                         onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                                </div>
                                <div class="project-info">
                                    <span>{{ $project->category }}</span>
                                    @if($project->slug)
                                        <h3><a href="{{ route('home.project-details', $project->slug) }}" style="color: inherit;">{{ $project->title }}</a></h3>
                                    @else
                                        <h3>{{ $project->title }}</h3>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12 text-center">
                            <p>Belum ada proyek yang ditambahkan.</p>
                        </div>
                        @endforelse
                        
                        <div class="col-12 d-flex justify-content-center mt-5">
                            {{ $projects->links() }}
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
    </div>
    <!-- main-project-area-end -->

    <!-- cta-area-start -->
    @include('includes.front.cta')
    <!-- cta-area-end -->


@endsection