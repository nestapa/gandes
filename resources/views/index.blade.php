@extends('layouts.front')

@section('title', $companyProfile->header_title ?? 'Beranda - Gandes Konstruksi')
@section('meta_description', Str::limit(strip_tags($companyProfile->header_content ?? 'Selamat datang di Gandes Konstruksi, solusi terpercaya untuk kebutuhan konstruksi Anda. Kami menawarkan layanan berkualitas tinggi dengan tim profesional.'), 160))
@section('meta_keywords', 'konstruksi, kontraktor, bangunan, teknik sipil, gandes')

@section('content')
    <!-- slider-area-start -->
    <div class="slider-area">
        <div class="slider-active owl-carousel">
            <div class="single-slider bg-img-1">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 offset-xl-1 col-lg-7">
                            <div class="slider-content">
                                <p>Kualitas terbaik. Layanan terpercaya. Tim profesional</p>
                                <h3>Solusi Konstruksi Terpercaya</h3>
                                <div class="slider-btn">
                                    <a class="boxed-btn2" href="{{ route('home.service') }}">Layanan Kami <i
                                            class="Flaticon flaticon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-slider bg-img-1">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 offset-xl-1 col-lg-7">
                            <div class="slider-content">
                                <p>Inovasi. Estetika. Fungsional.</p>
                                <h3>Portofolio Proyek Unggulan</h3>
                                <div class="slider-btn">
                                    <a class="boxed-btn2" href="{{ route('home.project') }}">Lihat Proyek <i
                                            class="Flaticon flaticon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="single-slider bg-img-1">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 offset-xl-1 col-lg-7">
                            <div class="slider-content">
                                <p>Wawasan. Berita. Edukasi.</p>
                                <h3>Informasi & Artikel Terkini</h3>
                                <div class="slider-btn">
                                    <a class="boxed-btn2" href="{{ route('home.blog') }}">Baca Blog <i
                                            class="Flaticon flaticon-right-arrow"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider-area-end -->

    <!-- service-area-start -->
    <div class="service-area">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="section-title text-center mb-65">
                    <span>LAYANAN KAMI</span>
                    <h3>Solusi konstruksi <br>
                        terlengkap</h3>
                </div>
            </div>
            <div class="row">
                @foreach($services as $service)
                <div class="col-xl-4 col-md-4">
                    <div class="single-service">
                        <div class="service-thumb">
                            <img src="{{ $service->image ? Storage::url($service->image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                                 alt="{{ $service->title }}" 
                                 style="width: 100%; height: 200px; object-fit: cover;"
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                        </div>
                        <h3>{{ $service->title }}</h3>
                        <p>{{ Str::limit(strip_tags($service->excerpt), 80) }}</p>
                        <a href="{{ route('home.service-details', $service->slug) }}" class="read-more">Selengkapnya</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- service-area-end -->

    <!-- project-area-start -->
    <div class="project-area bg-img-2 overlay">
        <div class="container-fluid p-lg-0">
            <div class="row justify-content-end no-gutters">
                <div class="col-xl-4 col-md-6">
                    <div class="section-title text-white mb-65 ml-80">
                        <h3>Lihat proyek <br>
                            terbaru kami</h3>
                        <p>Proyek konstruksi dengan kualitas terbaik.</p>
                        <div class="more-project">
                            <a href="{{ route('home.project') }}">Proyek Lainnya</a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-md-6">
                    <div class="project-active owl-carousel">
                        @foreach($projects as $project)
                        <div class="single-project">
                            <div class="project-thumb">
                                <img src="{{ $project->image ? Storage::url($project->image) : 'https://placehold.co/600x400?text=No+Image' }}" 
                                     alt="{{ $project->title }}" 
                                     style="width: 100%; height: 350px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='https://placehold.co/600x400?text=No+Image';">
                            </div>
                            <div class="project-info">
                                <span>{{ $project->category }}</span>
                                <h3><a href="{{ route('home.project-details', $project->slug) }}" style="color:white; text-decoration:none;">{{ $project->title }}</a></h3>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- project-area-end -->

    <!-- about start -->
    <div class="about-area section-padding">
        <div class="pattent-bg-img">
            <img src="{{ asset('templates/img/about/pattern.png') }}" alt="">
        </div>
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
                        <h3>{!! nl2br(e($companyProfile->header_title ?? 'Solusi konstruksi <br> inovatif')) !!}</h3>
                        <p class="para-text">
                            {!! $companyProfile->header_content ?? 'Perusahaan konstruksi terpercaya dengan pengalaman puluhan tahun mengerjakan berbagai proyek berskala nasional.' !!}
                        </p>
                        <a href="{{ route('home.about') }}" class="boxed-btn">Pelajari Lebih Lanjut</a>
                    </div>
                </div>
            </div>
            <div class="about-pro-active owl-carousel pt-120">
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
                                <h3>{{ $companyProfile->count_review ?? '50' }}</h3>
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