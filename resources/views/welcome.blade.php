@extends('layouts.applanding')
@section('contentlanding')
    {{-- <section class="saas_banner_area_two">
        <div class="section_intro">
            <div class="section_container">
                <div class="intro">
                    <div class=" intro_content">
                        <h1 class="f_700 f_size_50 w_color f_p">Selamat Datang di Layanan PPID</h1>
                        <p class="w_color f_size_18">Kami akan melayani segala Informasi Publik yang anda butuhkan tentang Pemerintah Kota Bukittinggi</p>
                    </div>
                </div>
            </div>
        </div>
        <img class="shap_img" src="{{asset('landing-page/img/home-10/shape.png')}}" alt="">
        <div class="animation_img wow fadeInUp" data-wow-delay="0.3s">
            <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    @foreach($banner as $key => $value)
                        <li data-target="#carouselExampleCaptions" data-slide-to="{{ $key }}" class="{{ ($key == 0) ? 'active' : '' }}"></li>
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @foreach($banner as $item)
                        <div class="carousel-item {{ ($key == 0) ? 'active' : '' }}">
                            <img src="{{ asset($item->gambar) }}" class="img-fluid img-thumbnail" alt="{{ $value->judul }}" style="width: 830px; height: 517px;">
                            <div class="carousel-caption d-none d-md-block">
                            <h5>{{ $item->judul }}</h5>
                            <p>{{ $item->text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
        <br>
    </section> --}}
    <section class="new_startup_banner_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 d-flex align-items-center">
                    <div class="new_startup_content">
                        <h2 class="f_700 f_size_40 l_height50 w_color mb_20 wow fadeInRight" data-wow-delay="0.3s">Selamat Datang di Portal Resmi<br><span>PPID</span> Kota Bukittinggi</h2>
                    </div>
                </div>
                <div class="col-lg-8 wow fadeInLeft" data-wow-delay="0.4s">
                    <div class="new_startup_img">
                        <div class="line line_one"><img src="{{asset('landing-page/img/new/line_01.png')}}" alt=""></div>
                        <div class="line line_two"><img src="{{asset('landing-page/img/new/line_02.png')}}" alt=""></div>
                        <div class="line line_three"><img src="{{asset('landing-page/img/new/line_03.png')}}" alt=""></div>
                        {{-- <img src="{{asset('landing-page/img/new/startup_banner_img.png')}}" alt=""> --}}
                        <div id="carouselExampleCaptions" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                @foreach($banner as $key => $value)
                                    <li data-target="#carouselExampleCaptions" data-slide-to="{{ $key }}" class="{{ ($key == 0) ? 'active' : '' }}"></li>
                                @endforeach
                            </ol>
                            <div class="carousel-inner">
                                @foreach($banner as $key => $value)
                                    <div class="carousel-item {{ ($key == 0) ? 'active' : '' }}">
                                        <img src="{{ Storage::url($value->gambar) }}" class="d-block w-100" alt="{{ $value->judul }}" style="width: 700px; height: 400px;">
                                        {{-- <img src="{{ Storage::url($value->gambar) }}" class="img-fluid img-thumbnail" alt="{{ $value->judul }}" style="width: 830px; height: 517px;"> --}}
                                        <div class="carousel-caption d-none d-md-block">
                                        <h5>{{ $value->judul }}</h5>
                                        <p>{{ $value->text }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleCaptions" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleCaptions" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <section class="support_subscribe_area sec_pad">
        <img class="h_leaf one wow fadeInUp" data-wow-delay="0.4s" src="img/new-home/tree-left.png" alt="">
        <img class="h_leaf two wow fadeInUp" data-wow-delay="0.6s" src="img/new-home/tree-right.png" alt="">
        <div class="container">
            <form action="#" class="support_subscribe mailchimp" method="post" novalidate="true">
                <input type="text" name="EMAIL" class="form-control memail" placeholder="Cari Informasi">
                <button class="btn btn-submit" type="submit"><i class="ti-arrow-right"></i></button>
                <p class="mchimp-errmessage" style="display: none;"></p>
                <p class="mchimp-sucmessage" style="display: none;"></p>
            </form>
            <div class="sec_title text-center mb_50 wow fadeInUp" data-wow-delay="0.3s">
                <h2 class="f_p f_size_30 l_height50 f_600 t_color3">Belum Menemukan informasi yang kamu cari?</h2>
                <p class="f_400 f_size_16">Klik Tombol Dibawah untuk mengajukan permohonan.</p>
                <div class="text-center">
                    <a href="{{route('register')}}" class="btn_hover agency_banner_btn pay_btn pay_btn_two cus_mb-10">Ajukan Permohonan</a>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="support_integration_area">
        <div class="container">
            {{-- <div class="sec_title text-center mb_70 wow fadeInUp" data-wow-delay="0.3s">
                <h2 class="f_p f_size_30 l_height50 f_600 t_color3">Software Integrations</h2>
                <p class="f_400 f_size_16 mb-0">Why I say old chap that is spiffing lavatory chip shop gosh off his nut, smashing boot<br> are you taking the piss posh loo brilliant matie boy.!</p>
            </div> --}}
            <div class="container">
                <form action="{{ route('informasipublik.search') }}" class="support_subscribe" method="post" novalidate="false">
                    @csrf
                    <input type="text" name="judul" id="judul" class="form-control memail" placeholder="Cari Informasi">
                    <button class="btn btn-submit" type="submit"><i class="ti-arrow-right"></i></button>
                    <p class="mchimp-errmessage" style="display: none;"></p>
                    <p class="mchimp-sucmessage" style="display: none;"></p>
                </form>
                <div class="sec_title text-center mb_50 wow fadeInUp" data-wow-delay="0.3s">
                    <h2 class="f_p f_size_30 l_height50 f_600 t_color3">Belum Menemukan informasi yang kamu cari?</h2>
                    <p class="f_400 f_size_16">Klik Tombol Dibawah untuk mengajukan permohonan.</p>
                    <div class="text-center">
                    @if(Auth::check())
                        <a href="{{ route('permohonaninformasisss.create') }}" class="btn_hover agency_banner_btn pay_btn pay_btn_two cus_mb-10">Ajukan Permohonan</a>
                    @else
                        <a href="{{route('register')}}" class="btn_hover agency_banner_btn pay_btn pay_btn_two cus_mb-10">Ajukan Permohonan</a>
                    @endif
                    </div>
                </div>
            </div>
            <div class="row flex-row-reverse">
                <div class="col-lg-12 col-md-10 col-sm-12">
                    <div class="row">
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('transparansi') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/home-10/icon2.png')}}" width="50px" height="50px" alt="">
                                <h5>Transparansi</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('informasipublik/dip') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/home-10/icon1.png')}}" width="50px" height="50px" alt="">
                                <h5>Daftar Informasi Publik</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('statistik-kota') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/pos/statistics.png')}}" width="50px" height="50px" alt="">
                                <h5>Statistik Kota</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('galeri-view') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/erp-home/erp_icon4.png')}}" width="50px" height="50px" alt="">
                                <h5>Galeri</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('forums') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/new-home/webhooks.png')}}" width="50px" height="50px" alt="">
                                <h5>Forum PLID</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('survei-kepuasan') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/seo/icon5.png')}}" width="50px" height="50px" alt="">
                                <h5>Survei Kepuasan</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="{{ url('statistik-ppid') }}" class="s_integration_item">
                                <img src="{{asset('landing-page/img/statistik.jpg')}}" width="50px" height="50px" alt="">
                                <h5>Statistik PPID</h5>
                            </a>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="https://tokoumkm.bukittinggikota.go.id/" class="s_integration_item">
                                <img src="{{asset('landing-page/img/logo-kota3.png')}}" width="50px" height="50px" alt="" target="_blank">
                                <h5>Toko UMKM</h5>
                            </a>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-6">
                            <a href="https://dispar.bukittinggikota.go.id/" class="s_integration_item">
                                <img src="{{asset('landing-page/img/logo-kota3.png')}}" width="50px" height="50px" alt="" target="_blank">
                                <h5>Dinas Pariwisata</h5>
                            </a>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-2 col-sm-12">
                    <img class="integration_img" src="img/new-home/tree.png" alt="">
                </div>
            </div>
        </div>
    </section>

    <section class="feedback_area_two sec_pad" style="position-relative; overflow:hidden;">
        <div class="container custom_container">
            <div class="sec_title mb_70 wow fadeInUp" data-wow-delay="0.4s">
                <h2 class="f_p f_size_40 l_height50 f_500 w_color">Bukittinggi Hari Ini</h2>
                {{-- <p class="f_400 f_size_18 mb-0">We bring together everything from balances and bills to your credit score and more.</p> --}}
            </div>
            <div id="fslider_three" class="feedback_slider_two owl-carousel">
            
                <div class="item">
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fpemkotbukittinggi%2F&tabs=timeline&width=340&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="340" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
                </div>

                <!-- <div class="item">
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fkominfobukittinggi&tabs=timeline&width=340&height=500&small_header=true&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" width="340" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
                </div> -->
               
                <div class="item">
                    <div class="box-item" style="width: 350px; height: 500px; overflow-y:scroll;">
                        <blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/reel/DC84SGxS-ke/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14" style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/reel/DC84SGxS-ke/?utm_source=ig_embed&amp;utm_campaign=loading" style=" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;" target="_blank"> <div style=" display: flex; flex-direction: row; align-items: center;"> <div style="background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;"></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;"></div></div></div><div style="padding: 19% 0;"></div> <div style="display:block; height:50px; margin:0 auto 12px; width:50px;"><svg width="50px" height="50px" viewBox="0 0 60 60" version="1.1" xmlns="https://www.w3.org/2000/svg" xmlns:xlink="https://www.w3.org/1999/xlink"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-511.000000, -20.000000)" fill="#000000"><g><path d="M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631"></path></g></g></g></svg></div><div style="padding-top: 8px;"> <div style=" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;">View this post on Instagram</div></div><div style="padding: 12.5% 0;"></div> <div style="display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;"><div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);"></div> <div style="background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;"></div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);"></div></div><div style="margin-left: 8px;"> <div style=" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;"></div> <div style=" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)"></div></div><div style="margin-left: auto;"> <div style=" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);"></div> <div style=" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);"></div> <div style=" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);"></div></div></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;"></div></div></a><p style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; line-height:17px; margin-bottom:0; margin-top:8px; overflow:hidden; padding:8px 0 7px; text-align:center; text-overflow:ellipsis; white-space:nowrap;"><a href="https://www.instagram.com/reel/DC84SGxS-ke/?utm_source=ig_embed&amp;utm_campaign=loading" style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:normal; line-height:17px; text-decoration:none;" target="_blank">A post shared by Pemerintah Kota Bukittinggi (@pemko_bukittinggi)</a></p></div></blockquote>
                            <script async src="//www.instagram.com/embed.js"></script>
                    </div>
                </div>

                <div class="item">
                    <div class="box-item" style="width: 350px; height: 500px; overflow-y:scroll;">
                       <blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/reel/DDB4MLpTHaX/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14" style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:540px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/reel/DDB4MLpTHaX/?utm_source=ig_embed&amp;utm_campaign=loading" style=" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;" target="_blank"> <div style=" display: flex; flex-direction: row; align-items: center;"> <div style="background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;"></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;"></div></div></div><div style="padding: 19% 0;"></div> <div style="display:block; height:50px; margin:0 auto 12px; width:50px;"><svg width="50px" height="50px" viewBox="0 0 60 60" version="1.1" xmlns="https://www.w3.org/2000/svg" xmlns:xlink="https://www.w3.org/1999/xlink"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-511.000000, -20.000000)" fill="#000000"><g><path d="M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631"></path></g></g></g></svg></div><div style="padding-top: 8px;"> <div style=" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;">View this post on Instagram</div></div><div style="padding: 12.5% 0;"></div> <div style="display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;"><div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);"></div> <div style="background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;"></div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);"></div></div><div style="margin-left: 8px;"> <div style=" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;"></div> <div style=" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)"></div></div><div style="margin-left: auto;"> <div style=" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);"></div> <div style=" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);"></div> <div style=" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);"></div></div></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;"></div></div></a><p style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; line-height:17px; margin-bottom:0; margin-top:8px; overflow:hidden; padding:8px 0 7px; text-align:center; text-overflow:ellipsis; white-space:nowrap;"><a href="https://www.instagram.com/reel/DDB4MLpTHaX/?utm_source=ig_embed&amp;utm_campaign=loading" style=" color:#c9c8cd; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:normal; line-height:17px; text-decoration:none;" target="_blank">A post shared by Balai POM di Payakumbuh (@bpom.payakumbuh)</a></p></div></blockquote>
                            <script async src="//www.instagram.com/embed.js"></script>
                    </div>
                </div>
                
                <!-- <div class="item">
                    <script src="https://apps.elfsight.com/p/platform.js" defer></script>
                    <div class="elfsight-app-58b2a352-ca5b-40c8-8aed-d05a09f14537"></div>
                </div> -->
            </div>
        </div>
    </section>

    <section class="partner_logo_area_three  bg_color">
        <div class="container">
            {{-- <div class="row partner_info partner_info_two ">
                <div class="logo_item wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                    <a href="https://www.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/websitekota.png')}}" height="55px" alt=""></a>
                </div>
                <div class="logo_item wow fadeInLeft" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInLeft;">
                    <a href="https://jdih.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/jdih.png')}}" height="55px" alt=""></a>
                </div>
                <div class="logo_item wow fadeInLeft" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeInLeft;">
                    <a href="https://lpse.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/lpse.png')}}" height="55px" alt=""></a>
                </div>
                <div class="logo_item wow fadeInLeft" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: fadeInLeft;">
                    <a href="https://www.lapor.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/Lapor-SP4N.png')}}" height="55px" alt=""></a>
                </div>
                <div class="logo_item wow fadeInLeft" data-wow-delay="1.0s" style="visibility: visible; animation-delay: 1.0s; animation-name: fadeInLeft;">
                    <a href="https://covid19.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/corona.png')}}" height="80px" alt=""></a>
                </div>
                <div class="logo_item wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                    <a href="https://covid19.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/kliping.png')}}" height="80px" alt=""></a>
                </div>
            </div> --}}
            <div class="row partner_info partner_info_two ">
                <!-- <div class="marquee">
                    <div class="marquee__content"> -->
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                                <a href="https://www.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/websitekota.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                                <a href="https://splp.bukittinggikota.go.id/" target="_blank"><h1><strong>SPLP</strong></h1></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInLeft;">
                                <a href="https://pusdigi.bukittinggikota.go.id/" target="_blank"><h1><strong>PUSDIGI</strong></h1></a>
                            </div>        
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 0.4s; animation-name: fadeInLeft;">
                                <a href="https://jdih.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/jdih.png')}}" height="60" width="60" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.4s" style="visibility: visible; animation-delay: 1,2s; animation-name: fadeInLeft;">
                                <a href="https://sbh.bukittinggikota.go.id" target="_blank"><img src="{{asset('landing-page/img/logo_website/sbh.png')}}" height="60" width="60" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.6s" style="visibility: visible; animation-delay: 0.6s; animation-name: fadeInLeft;">
                                <a href="https://lpse.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/lpse.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="0.8s" style="visibility: visible; animation-delay: 0.8s; animation-name: fadeInLeft;">
                                <a href="https://www.lapor.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/Lapor-SP4N.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.0s" style="visibility: visible; animation-delay: 1.0s; animation-name: fadeInLeft;">
                                <a href="https://covid19.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/corona.png')}}" height="60" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="http://news.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/kliping.png')}}" height="60" width="60" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://bukittinggikota.sikn.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/logo-anri.jpg')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://jikn.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/logo-anri.jpg')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://www.sikeda.bukittinggikota.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/logo-anri.jpg')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://ppid.sumbarprov.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/ppid-sumbar.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://komisiinformasi.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/logo_politisize.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://ppid.kemendagri.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/kemendagri.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex justify-content-center wow fadeInLeft" data-wow-delay="1.2s" style="visibility: visible; animation-delay: 1.2s; animation-name: fadeInLeft;">
                                <a href="https://eppid.kominfo.go.id/" target="_blank"><img src="{{asset('landing-page/img/logo_website/logo-kominfo.png')}}" height="50" width="100%" alt=""></a>
                            </div>
                        </div>
                    <!-- </div>
                </div> -->
            </div>
        </div>
    </section>

    
        <!-- Floating Action Button for Accessibility -->
    <div class="accessibility-fab">
        <button class="fab-main" id="accessibilityBtn" title="Fitur Aksesibilitas">
            <i class="fas fa-universal-access"></i>
        </button>
        <div class="fab-menu" id="accessibilityMenu">
            <div class="fab-menu-header">
                <h5>Fitur Aksesibilitas</h5>
                <button class="close-menu" id="closeMenu">&times;</button>
            </div>
            <div class="fab-menu-content">
                <button class="fab-option" data-action="voice-mode">
                    <i class="fas fa-volume-up"></i> Mode Suara
                </button>
                <button class="fab-option" data-action="increase-text">
                    <i class="fas fa-search-plus"></i> Perbesar Teks
                </button>
                <button class="fab-option" data-action="decrease-text">
                    <i class="fas fa-search-minus"></i> Perkecil Teks
                </button>
                <button class="fab-option" data-action="grayscale">
                    <i class="fas fa-adjust"></i> Skala Abu-abu
                </button> 
                <button class="fab-option" data-action="high-contrast">
                    <i class="fas fa-eye"></i> Kontras Tinggi
                </button>
                <button class="fab-option" data-action="dark-background">
                    <i class="fas fa-moon"></i> Latar Gelap
                </button>
                <button class="fab-option" data-action="light-background">
                    <i class="fas fa-sun"></i> Latar Terang
                </button>
                <button class="fab-option" data-action="readable-font">
                    <i class="fas fa-font"></i> Tulisan Dapat Dibaca
                </button>
                <button class="fab-option" data-action="underline-links">
                    <i class="fas fa-underline"></i> Garis Bawahi Tautan 
                </button>
                <button class="fab-option" data-action="text-align">
                    <i class="fas fa-align-left"></i> Rata Tulisan
                </button>
                <button class="fab-option" data-action="reset-all"> 
                    <i class="fas fa-undo"></i> Atur Ulang
                </button>
            </div>
        </div>
    </div>

    <style>
        .accessibility-fab {
            position: fixed;
            top: 50%;
            right: 30px;
            transform: translateY(-50%);
            z-index: 1000;
        }

        .fab-main {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 123, 255, 0.4);
            cursor: pointer;
            font-size: 24px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .fab-main:hover {
            background: #0056b3;
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(0, 123, 255, 0.6);
        }

        .fab-menu {
            position: absolute;
            top: 50%;
            right: 70px;
            transform: translateY(-50%);
            width: 300px;
            max-height: 500px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: none;
            overflow: hidden;
            border: 1px solid #e0e0e0;
        }

        .fab-menu.show {
            display: block;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fab-menu-header {
            background: #007bff;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .fab-menu-header h5 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
        }

        .close-menu {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            line-height: 1;
            padding: 0;
        }

        .fab-menu-content {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px 0;
        }

        .fab-option {
            width: 100%;
            padding: 12px 20px;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            transition: background-color 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            color: #333;
        }

        .fab-option:hover {
            background-color: #f8f9fa;
        }

        .fab-option.active {
            background-color: #e3f2fd;
            color: #007bff;
        }

        .fab-option i {
            width: 20px;
            text-align: center;
        }

        /* Accessibility Features Styles */
        .high-contrast {
            filter: contrast(200%);
        }

        .grayscale {
            filter: grayscale(100%);
        }

        .dark-background {
            background-color: #121212 !important;
            color: #ffffff !important;
        }

        .dark-background * {
            background-color: inherit !important;
            color: inherit !important;
        }

        .light-background {
            background-color: #ffffff !important;
            color: #000000 !important;
        }

        .readable-font {
            font-family: 'Arial', 'Helvetica', sans-serif !important;
        }

        .underline-links a {
            text-decoration: underline !important;
        }

        .text-align-left {
            text-align: left !important;
        }

        .text-align-center {
            text-align: center !important;
        }

        .text-align-right {
            text-align: right !important;
        }

        .text-size-small {
            font-size: 0.8em !important;
        }

        .text-size-large {
            font-size: 1.2em !important;
        }

        .text-size-extra-large {
            font-size: 1.5em !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .accessibility-fab {
                top: 50%;
                right: 20px;
                transform: translateY(-50%);
            }

            .fab-main {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .fab-menu {
                width: 280px;
                right: 60px;
                top: 50%;
                transform: translateY(-50%);
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const accessibilityBtn = document.getElementById('accessibilityBtn');
            const accessibilityMenu = document.getElementById('accessibilityMenu');
            const closeMenu = document.getElementById('closeMenu');
            const fabOptions = document.querySelectorAll('.fab-option');
            
            let currentFontSize = 1;
            let isVoiceMode = false;
            let currentTextAlign = 'left';

            // Toggle menu
            accessibilityBtn.addEventListener('click', function() {
                accessibilityMenu.classList.toggle('show');
            });

            // Close menu
            closeMenu.addEventListener('click', function() {
                accessibilityMenu.classList.remove('show');
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!accessibilityBtn.contains(e.target) && !accessibilityMenu.contains(e.target)) {
                    accessibilityMenu.classList.remove('show');
                }
            });

            // Handle accessibility options
            fabOptions.forEach(option => {
                option.addEventListener('click', function() {
                    const action = this.getAttribute('data-action');
                    handleAccessibilityAction(action, this);
                });
            });

            function handleAccessibilityAction(action, element) {
                const body = document.body;

                switch(action) {
                    case 'voice-mode':
                        toggleVoiceMode(element);
                        break;
                    case 'increase-text':
                        adjustFontSize(0.1);
                        break;
                    case 'decrease-text':
                        adjustFontSize(-0.1);
                        break;
                    case 'grayscale':
                        toggleClass(body, 'grayscale', element);
                        break;
                    case 'high-contrast':
                        toggleClass(body, 'high-contrast', element);
                        break;
                    case 'dark-background':
                        body.classList.remove('light-background');
                        toggleClass(body, 'dark-background', element);
                        updateButtonState('light-background', false);
                        break;
                    case 'light-background':
                        body.classList.remove('dark-background');
                        toggleClass(body, 'light-background', element);
                        updateButtonState('dark-background', false);
                        break;
                    case 'readable-font':
                        toggleClass(body, 'readable-font', element);
                        break;
                    case 'underline-links':
                        toggleClass(body, 'underline-links', element);
                        break;
                    case 'text-align':
                        toggleTextAlign(element);
                        break;
                    case 'reset-all':
                        resetAll();
                        break;
                }
            }

            function toggleClass(element, className, button) {
                element.classList.toggle(className);
                button.classList.toggle('active');
            }

            function toggleVoiceMode(button) {
                isVoiceMode = !isVoiceMode;
                button.classList.toggle('active');
                
                if (isVoiceMode) {
                    // Enable voice mode - you can integrate with Web Speech API here
                    console.log('Voice mode enabled');
                    if ('speechSynthesis' in window) {
                        // Read the welcome message first
                        const welcomeMessage = 'Selamat Datang di Portal Resmi PPID Kota Bukittinggi. Kami akan melayani segala Informasi Publik yang anda butuhkan tentang Pemerintah Kota Bukittinggi.';
                        const utterance = new SpeechSynthesisUtterance(welcomeMessage);
                        utterance.rate = 0.8;
                        utterance.pitch = 1;
                        utterance.volume = 1;
                        utterance.lang = 'id-ID'; // Set bahasa Indonesia
                        
                        // Set voice to Indonesian if available
                        const voices = speechSynthesis.getVoices();
                        const indonesianVoice = voices.find(voice => 
                            voice.lang.includes('id-ID') || 
                            voice.lang.includes('id') || 
                            voice.name.toLowerCase().includes('indonesia') ||
                            voice.name.toLowerCase().includes('indonesian')
                        );
                        if (indonesianVoice) {
                            utterance.voice = indonesianVoice;
                            console.log('Menggunakan suara Indonesia:', indonesianVoice.name);
                        }
                        
                        speechSynthesis.speak(utterance);
                        
                        // Add event listener to read page content when hovering
                        enableVoiceNavigation();
                    } else {
                        alert('Browser Anda tidak mendukung fitur Text-to-Speech');
                    }
                } else {
                    console.log('Voice mode disabled');
                    if ('speechSynthesis' in window) {
                        speechSynthesis.cancel();
                        const farewell = 'Mode suara dinonaktifkan';
                        const utterance = new SpeechSynthesisUtterance(farewell);
                        utterance.rate = 0.8;
                        utterance.lang = 'id-ID';
                        speechSynthesis.speak(utterance);
                    }
                    disableVoiceNavigation();
                }
            }

            function adjustFontSize(increment) {
                currentFontSize += increment;
                currentFontSize = Math.max(0.5, Math.min(2, currentFontSize));
                document.documentElement.style.fontSize = currentFontSize + 'em';
            }

            function toggleTextAlign(button) {
                const alignments = ['left', 'center', 'right'];
                const currentIndex = alignments.indexOf(currentTextAlign);
                const nextIndex = (currentIndex + 1) % alignments.length;
                currentTextAlign = alignments[nextIndex];
                
                // Remove all text alignment classes
                alignments.forEach(align => {
                    document.body.classList.remove(`text-align-${align}`);
                });
                
                // Add new alignment class
                document.body.classList.add(`text-align-${currentTextAlign}`);
                
                // Update button text
                const icon = button.querySelector('i');
                icon.className = `fas fa-align-${currentTextAlign}`;
                
                button.classList.add('active');
                setTimeout(() => button.classList.remove('active'), 1000);
            }

            function updateButtonState(action, isActive) {
                const button = document.querySelector(`[data-action="${action}"]`);
                if (button) {
                    if (isActive) {
                        button.classList.add('active');
                    } else {
                        button.classList.remove('active');
                    }
                }
            }

            function resetAll() {
                // Reset all classes
                const body = document.body;
                body.className = body.className.replace(/grayscale|high-contrast|dark-background|light-background|readable-font|underline-links|text-align-\w+/g, '');
                
                // Reset font size
                currentFontSize = 1;
                document.documentElement.style.fontSize = '';
                
                // Reset voice mode
                isVoiceMode = false;
                if ('speechSynthesis' in window) {
                    speechSynthesis.cancel();
                }
                
                // Reset text alignment
                currentTextAlign = 'left';
                
                // Remove active states from all buttons
                fabOptions.forEach(option => {
                    option.classList.remove('active');
                });
                
                // Close menu
                accessibilityMenu.classList.remove('show');
                
                console.log('All accessibility features reset');
            }

            // Add voice narration for links and buttons when voice mode is active
            function enableVoiceNavigation() {
                document.addEventListener('mouseenter', voiceMouseEnterHandler, true);
                document.addEventListener('click', voiceClickHandler, true);
                
                // Add keyboard navigation for voice mode
                document.addEventListener('keydown', voiceKeydownHandler);
            }
            
            function disableVoiceNavigation() {
                document.removeEventListener('mouseenter', voiceMouseEnterHandler, true);
                document.removeEventListener('click', voiceClickHandler, true);
                document.removeEventListener('keydown', voiceKeydownHandler);
            }
            
            function voiceMouseEnterHandler(e) {
                if (isVoiceMode && 'speechSynthesis' in window) {
                    // Stop current speech
                    speechSynthesis.cancel();
                    
                    let textToSpeak = '';
                    
                    if (e.target.tagName === 'A') {
                        textToSpeak = 'Tautan: ' + (e.target.textContent.trim() || e.target.getAttribute('title') || e.target.getAttribute('alt') || 'tautan');
                    } else if (e.target.tagName === 'BUTTON') {
                        textToSpeak = 'Tombol: ' + (e.target.textContent.trim() || e.target.getAttribute('title') || e.target.getAttribute('alt') || 'tombol');
                    } else if (e.target.tagName === 'H1' || e.target.tagName === 'H2' || e.target.tagName === 'H3' || e.target.tagName === 'H4' || e.target.tagName === 'H5') {
                        textToSpeak = 'Judul: ' + e.target.textContent.trim();
                    } else if (e.target.tagName === 'P') {
                        textToSpeak = e.target.textContent.trim();
                    } else if (e.target.tagName === 'IMG') {
                        textToSpeak = 'Gambar: ' + (e.target.getAttribute('alt') || e.target.getAttribute('title') || 'gambar');
                    }
                    
                    if (textToSpeak && textToSpeak.length > 0) {
                        const utterance = new SpeechSynthesisUtterance(textToSpeak);
                        utterance.rate = 0.9;
                        utterance.pitch = 1;
                        utterance.volume = 0.8;
                        utterance.lang = 'id-ID'; // Set bahasa Indonesia
                        
                        // Set voice to Indonesian if available
                        const voices = speechSynthesis.getVoices();
                        const indonesianVoice = voices.find(voice => 
                            voice.lang.includes('id-ID') || 
                            voice.lang.includes('id') || 
                            voice.name.toLowerCase().includes('indonesia') ||
                            voice.name.toLowerCase().includes('indonesian')
                        );
                        if (indonesianVoice) {
                            utterance.voice = indonesianVoice;
                        }
                        
                        speechSynthesis.speak(utterance);
                    }
                }
            }
            
            function voiceClickHandler(e) {
                if (isVoiceMode && 'speechSynthesis' in window) {
                    const clickText = 'Diklik: ' + (e.target.textContent.trim() || e.target.getAttribute('title') || 'elemen');
                    const utterance = new SpeechSynthesisUtterance(clickText);
                    utterance.rate = 1;
                    utterance.lang = 'id-ID'; // Set bahasa Indonesia
                    
                    // Set voice to Indonesian if available
                    const voices = speechSynthesis.getVoices();
                    const indonesianVoice = voices.find(voice => 
                        voice.lang.includes('id-ID') || 
                        voice.lang.includes('id') || 
                        voice.name.toLowerCase().includes('indonesia') ||
                        voice.name.toLowerCase().includes('indonesian')
                    );
                    if (indonesianVoice) {
                        utterance.voice = indonesianVoice;
                    }
                    
                    speechSynthesis.speak(utterance);
                }
            }
            
            function voiceKeydownHandler(e) {
                if (isVoiceMode && 'speechSynthesis' in window) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        const focusedElement = document.activeElement;
                        if (focusedElement && focusedElement.textContent) {
                            const keyText = 'Dipilih: ' + focusedElement.textContent.trim();
                            const utterance = new SpeechSynthesisUtterance(keyText);
                            utterance.rate = 1;
                            utterance.lang = 'id-ID'; // Set bahasa Indonesia
                            
                            // Set voice to Indonesian if available
                            const voices = speechSynthesis.getVoices();
                            const indonesianVoice = voices.find(voice => 
                                voice.lang.includes('id-ID') || 
                                voice.lang.includes('id') || 
                                voice.name.toLowerCase().includes('indonesia') ||
                                voice.name.toLowerCase().includes('indonesian')
                            );
                            if (indonesianVoice) {
                                utterance.voice = indonesianVoice;
                            }
                            
                            speechSynthesis.speak(utterance);
                        }
                    }
                }
            }
            
            // Load voices when available
            speechSynthesis.addEventListener('voiceschanged', function() {
                const voices = speechSynthesis.getVoices();
                console.log('Daftar suara yang tersedia:');
                voices.forEach((voice, index) => {
                    console.log(`${index}: ${voice.name} (${voice.lang}) - ${voice.default ? 'Default' : ''}`);
                });
                
                // Cari dan log suara Indonesia yang tersedia
                const indonesianVoices = voices.filter(voice => 
                    voice.lang.includes('id-ID') || 
                    voice.lang.includes('id') || 
                    voice.name.toLowerCase().includes('indonesia') ||
                    voice.name.toLowerCase().includes('indonesian')
                );
                
                if (indonesianVoices.length > 0) {
                    console.log('Suara Bahasa Indonesia yang tersedia:');
                    indonesianVoices.forEach(voice => {
                        console.log(`- ${voice.name} (${voice.lang})`);
                    });
                } else {
                    console.log('Tidak ada suara Bahasa Indonesia yang tersedia. Menggunakan suara default.');
                }
            });
            
            // Read welcome message when page loads if voice mode is enabled
            function readWelcomeOnLoad() {
                if (isVoiceMode && 'speechSynthesis' in window) {
                    setTimeout(() => {
                        const welcomeText = 'Halaman berhasil dimuat. Selamat Datang di Portal Resmi PPID Kota Bukittinggi';
                        const utterance = new SpeechSynthesisUtterance(welcomeText);
                        utterance.rate = 0.8;
                        utterance.lang = 'id-ID'; // Set bahasa Indonesia
                        
                        // Set voice to Indonesian if available
                        const voices = speechSynthesis.getVoices();
                        const indonesianVoice = voices.find(voice => 
                            voice.lang.includes('id-ID') || 
                            voice.lang.includes('id') || 
                            voice.name.toLowerCase().includes('indonesia') ||
                            voice.name.toLowerCase().includes('indonesian')
                        );
                        if (indonesianVoice) {
                            utterance.voice = indonesianVoice;
                        }
                        
                        speechSynthesis.speak(utterance);
                    }, 1000);
                }
            }
            
            // Add manual read function for specific sections
            function readSection(sectionText, prefix = '') {
                if ('speechSynthesis' in window) {
                    speechSynthesis.cancel();
                    const fullText = prefix + sectionText;
                    const utterance = new SpeechSynthesisUtterance(fullText);
                    utterance.rate = 0.8;
                    utterance.pitch = 1;
                    utterance.lang = 'id-ID'; // Set bahasa Indonesia
                    
                    // Set voice to Indonesian if available
                    const voices = speechSynthesis.getVoices();
                    const indonesianVoice = voices.find(voice => 
                        voice.lang.includes('id-ID') || 
                        voice.lang.includes('id') || 
                        voice.name.toLowerCase().includes('indonesia') ||
                        voice.name.toLowerCase().includes('indonesian')
                    );
                    if (indonesianVoice) {
                        utterance.voice = indonesianVoice;
                    }
                    
                    speechSynthesis.speak(utterance);
                }
            }
            
            // Add click listeners to main sections for voice reading
            document.addEventListener('DOMContentLoaded', function() {
                // Add voice button to main sections
                const mainTitle = document.querySelector('.new_startup_content h2');
                if (mainTitle && isVoiceMode) {
                    mainTitle.addEventListener('click', function() {
                        readSection(this.textContent, 'Judul utama: ');
                    });
                }
            });
            
            document.addEventListener('mouseenter', function(e) {
                if (isVoiceMode && 'speechSynthesis' in window) {
                    if (e.target.tagName === 'A' || e.target.tagName === 'BUTTON') {
                        const text = e.target.textContent || e.target.getAttribute('title') || e.target.getAttribute('alt');
                        if (text) {
                            const utterance = new SpeechSynthesisUtterance(text);
                            utterance.rate = 0.8;
                            utterance.lang = 'id-ID'; // Set bahasa Indonesia
                            
                            // Set voice to Indonesian if available
                            const voices = speechSynthesis.getVoices();
                            const indonesianVoice = voices.find(voice => 
                                voice.lang.includes('id-ID') || 
                                voice.lang.includes('id') || 
                                voice.name.toLowerCase().includes('indonesia') ||
                                voice.name.toLowerCase().includes('indonesian')
                            );
                            if (indonesianVoice) {
                                utterance.voice = indonesianVoice;
                            }
                            
                            speechSynthesis.speak(utterance);
                        }
                    }
                }
            }, true);
        });
    </script>
@endsection
