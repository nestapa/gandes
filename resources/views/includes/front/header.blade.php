    <!-- header-start -->
    <header>
        <div class="header-area ">
            <div class="header-top black-bg d-none d-md-block">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-md-6 col-lg-6">
                            <div class="header-contact">
                                <a href="tel:{{ $companyProfile->phone ?? '+62 812 3456 7890' }}"><i class="fa fa-phone"></i> {{ $companyProfile->phone ?? '+62 812 3456 7890' }}</a>
                                <a href="mailto:{{ $companyProfile->email ?? 'info@konstruksi.com' }}"><i class="fa fa-envelope"></i> {{ $companyProfile->email ?? 'info@konstruksi.com' }}</a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-md-6 col-lg-6">
                            <div class="header-top-menu">
                                <nav>
                                    <ul>
                                        <li><a href="{{ route('home.blog') }}">Berita</a></li>
                                        <li><a href="{{ route('home.about') }}">Tentang Kami</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="sticky-header" class="main-header-area white-bg">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-2 col-lg-2">
                            <div class="logo-img">
                                <a href="{{ route('home.index') }}">
                                    <h1 style="font-size: 36px; font-weight: bold; color: #333; margin: 0;">GANDES</h1>
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-7">
                            <div class="main-menu d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li><a class="{{ request()->routeIs('home.index') ? 'active' : '' }}" href="{{ route('home.index') }}">Beranda</a></li>
                                        <li><a class="{{ request()->routeIs('home.about') ? 'active' : '' }}" href="{{ route('home.about') }}">Tentang</a></li>
                                        <li><a href="#">Layanan <i class="ti-angle-down"></i></a>
                                            <ul class="submenu">
                                                <li><a href="{{ route('home.service') }}">Semua Layanan</a></li>
                                                @foreach($header_services as $h_service)
                                                    <li><a href="{{ route('home.service-details', $h_service->slug) }}">{{ Str::limit($h_service->title, 20) }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                        <li><a href="#">Proyek <i class="ti-angle-down"></i></a>
                                            <ul class="submenu">
                                                <li><a href="{{ route('home.project') }}">Semua Proyek</a></li>
                                                @foreach($header_projects as $h_project)
                                                    <li><a href="{{ route('home.project-details', $h_project->slug) }}">{{ Str::limit($h_project->title, 20) }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>
                                        <li><a href="#">Blog <i class="ti-angle-down"></i></a>
                                            <ul class="submenu">
                                                <li><a href="{{ route('home.blog') }}">Semua Blog</a></li>
                                                @foreach($header_blogs as $h_blog)
                                                    <li><a href="{{ route('home.single-blog', $h_blog->slug) }}">{{ Str::limit($h_blog->title, 20) }}</a></li>
                                                @endforeach
                                            </ul>
                                        </li>

                                        <li><a class="{{ request()->routeIs('home.contact') ? 'active' : '' }}" href="{{ route('home.contact') }}">Kontak</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 d-flex justify-content-end">
                            <div class="quote-area">
                                <div class="search-bar" style="display: none;">
                                    <a id="search_1" href="javascript:void(0)"><i class="fa fa-search"></i></a>
                                </div>
                                <div class="get-quote d-none d-lg-block">
                                    <a class="boxed-btn" href="{{ route('home.contact') }}">Penawaran</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </header>
    <!-- header-end -->
