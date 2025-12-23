    <!-- footer-start -->
    <footer class="footer-area ">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-3 col-xl-4">
                    <div class="single-footer-widget footer_1">
                        <a href="{{ route('home.index') }}"> 
                            <h1 style="font-size: 36px; font-weight: bold; color: #000; margin-bottom: 20px;">GANDES</h1>
                        </a>
                        <p>{!! nl2br(e($companyProfile->footer_description ?? 'Perusahaan konstruksi terpercaya dengan pengalaman puluhan tahun mengerjakan berbagai proyek berskala nasional.')) !!}</p>

                    </div>
                </div>

                <div class="col-sm-6 col-md-2 col-xl-2">
                    <div class="single-footer-widget">
                        <h4>Perusahaan</h4>
                        <ul>
                            <li><a href="{{ route('home.about') }}">Tentang Kami</a></li>
                            <li><a href="{{ route('home.service') }}">Layanan</a></li>
                            <li><a href="{{ route('home.project') }}">Proyek</a></li>
                            <li><a href="{{ route('home.blog') }}">Berita</a></li>
                            <li><a href="{{ route('home.contact') }}">Kontak</a></li>
                        </ul>

                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="single-footer-widget">
                        <h4>Layanan Unggulan</h4>
                        <ul>
                            @foreach($header_services as $h_service)
                                <li><a href="{{ route('home.service-details', $h_service->slug) }}">{{ Str::limit($h_service->title, 20) }}</a></li>
                            @endforeach
                        </ul>

                    </div>
                </div>
                <div class="col-sm-6 col-md-3 col-xl-3">
                    <div class="single-footer-widget footer_icon">
                        <h4>Hubungi Kami</h4>
                        <div class="office-location">
                            <ul>
                                <li>
                                    <strong>Alamat</strong>
                                    <p>{!! nl2br(e($companyProfile->address ?? 'Alamat Perusahaan')) !!}</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="copyright_part_text text-center">
                        <p class="footer-text m-0">
                            Hak Cipta &copy;<script>
                                document.write(new Date().getFullYear());
                            </script> Semua hak dilindungi | <b>Gandes</b>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer-end -->
