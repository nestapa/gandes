@extends('layouts.front')

@section('title', 'Tentang Kami - ' . ($companyProfile->header_title ?? 'Gandes'))
@section('meta_description', Str::limit(strip_tags($companyProfile->vision_content ?? 'Mengenal lebih dekat tentang Gandes...'), 160))
@section('meta_keywords', 'tentang gandes, profil perusahaan, visi misi, tim kami')

@section('content')
    <!-- breadcrumb-start -->
    <section class="breadcrumb breadcrumb_bg banner-bg-1 overlay2 ptb200">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-1">
                    <div class="breadcrumb_iner">
                        <div class="breadcrumb_iner_item">
                            <h2>Tentang Kami</h2>
                            <p> <a href="{{ route('home.index') }}">Beranda.</a> <span></span> Tentang</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- breadcrumb-end -->

    <!-- about start -->
    <div class="about-area section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7 col-md-12 col-lg-6">
                    <div class="about-thumb">
                        <img src="{{ $companyProfile->header_image ? Storage::url($companyProfile->header_image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                             alt=""
                             onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                        <a class="video-icon popup-video" href="{{ $companyProfile->video_url ?? 'https://www.youtube.com/watch?v=vb9uYBtqmeM' }}">
                            <i class="fa fa-play"></i>
                        </a>
                    </div>
                </div>
                <div class="col-xl-5 col-md-12 col-lg-6">
                    <div class="section-title mb-65">
                        <span>Tentang Perusahaan</span>
                        <h3>{!! nl2br(e($companyProfile->header_title)) !!}</h3>
                        <div class="para-text">
                            {!! $companyProfile->header_content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about end -->

    <!-- counter-start -->
    <div class="counter-area gray-bg">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-xl-4 col-md-4">
                    <div class="single-counter text-center">
                        <div class="icon">
                            <img src="{{ asset('templates/img/icon/conunter-icon.png') }}" alt="">
                        </div>
                        <div class="counter-number">
                            <h3><span class="counter">{{ $companyProfile->count_project ?? '400' }}</span><span>+</span></h3>
                            <p>Proyek <span>Selesai</span> </p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4">
                    <div class="single-counter text-center">
                        <div class="icon">
                            <img src="{{ asset('templates/img/icon/conunter-icon2.png') }}" alt="">
                        </div>
                        <div class="counter-number">
                            <h3><span class="counter">{{ $companyProfile->count_team ?? '30' }}</span><span>+</span></h3>
                            <p><span>Tim</span> Ahli</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-4">
                    <div class="single-counter text-center">
                        <div class="icon">
                            <img src="{{ asset('templates/img/icon/conunter-icon3.png') }}" alt="">
                        </div>
                        <div class="counter-number">
                            <h3><span class="counter">{{ $companyProfile->count_review ?? '350' }}</span><span>+</span></h3>
                            <p>Ulasan <span>Positif</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- counter-start -->

    <!-- about start -->
    <div class="about-area section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-5 col-md-12 col-lg-6">
                    <div class="section-title mb-65 p-0">
                        <span>Tentang Perusahaan</span>
                        <h3>{!! nl2br(e($companyProfile->vision_title)) !!}</h3>
                        <div class="para-text">
                            {!! $companyProfile->vision_content !!}
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-md-12 col-lg-6">
                    <div class="about-thumb">
                        <img src="{{ $companyProfile->vision_image ? Storage::url($companyProfile->vision_image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                             alt=""
                             onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- about end -->

    <!-- team-start -->
    <div class="team-area section-padding gray-bg">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="section-title text-center mb-65">
                    <span>AHLI INDUSTRI KAMI</span>
                    <h3>Temui para ahli industri kami</h3>
                </div>
            </div>
            <div class="row">
                @foreach($teams as $team)
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="single-team">
                        <div class="team-thumb">
                            <img src="{{ $team->image ? Storage::url($team->image) : 'https://placehold.co/400x500?text=User' }}" 
                                 alt="{{ $team->name }}"
                                 onerror="this.onerror=null;this.src='https://placehold.co/400x500?text=User';">
                            <div class="team-hover">
                                <div class="team-link">
                                    <ul>
                                        @if($team->facebook)<li><a href="{{ $team->facebook }}"> <i class="fa fa-facebook"></i> </a></li>@endif
                                        @if($team->twitter)<li><a href="{{ $team->twitter }}"> <i class="fa fa-twitter"></i> </a></li>@endif
                                        @if($team->linkedin)<li><a href="{{ $team->linkedin }}"> <i class="fa fa-linkedin"></i> </a></li>@endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="team-info text-center">
                            <h3>{{ $team->name }}</h3>
                            <p>{{ $team->role }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- team-end -->

    <!-- about start -->
    <div class="about-area section-padding">
        <div class="container">
            <div class="about-pro-active owl-carousel">
                @foreach($testimonials as $testi)
                <div class="row align-items-center">
                    <div class="col-xl-6 col-md-6 col-lg-6 ">
                        <div class="about-info-text">
                            <div class="quote">
                                <i class="Flaticon flaticon-quote"></i>
                            </div>
                            <div class="about-ratting">
                                @for($i = 0; $i < $testi->rating; $i++)
                                <i class="fa fa-star"></i>
                                @endfor
                            </div>
                            <div class="about-text">{!! $testi->content !!}</div>
                            <div class="about-author">
                                <div class="autor-thumb">
                                    <img src="{{ $testi->image ? Storage::url($testi->image) : 'https://placehold.co/100x100?text=User' }}" 
                                         alt="{{ $testi->name }}"
                                         onerror="this.onerror=null;this.src='https://placehold.co/100x100?text=User';">
                                </div>
                                <div class="auhor-text">
                                    <span>{{ $testi->name }}</span>
                                    <p>{{ $testi->role }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5 offset-xl-1 col-md-6">
                        <div class="about-review">
                            <img src="{{ asset('templates/img/about/about-project.jpg') }}" alt="">
                            <div class="project-review">
                                <h3>{{ $companyProfile->count_review ?? '350' }}</h3>
                                <p>Ulasan Positif</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- about end -->

    <!-- cta-area-start -->
    @include('includes.front.cta')
    <!-- cta-area-end -->


@endsection