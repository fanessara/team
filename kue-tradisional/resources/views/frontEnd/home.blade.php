@extends('layouts.app')

@section('title', 'Beranda - Pondok Kue')

@section('content')

    <section id="home-section" class="hero">
      <div class="home-slider owl-carousel">
        <div class="slider-item" style="background-image: url('{{ asset('images/kuetampilann1.jpg') }}');">
          <div class="overlay"></div>
          <div class="container">
            <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
              <div class="col-md-12 ftco-animate text-center">
                <h1 class="mb-2">Kami menyediakan Kue Kukus &amp; Kue gorengan dengan cita rasa yang lezat</h1>
                <h2 class="subheading mb-4">Dengan Bahan yang berkualitas menghadirkan rasa yang nikmat</h2>
                <p><a href="#" class="btn btn-primary">Lihat Detail</a></p>
              </div>
            </div>
          </div>
        </div>

        <div class="slider-item" style="background-image: url('{{ asset('images/risol-mayonaise_bg1.jpg') }}');">
          <div class="overlay"></div>
          <div class="container">
            <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
              <div class="col-sm-12 ftco-animate text-center">
                <h1 class="mb-2">100% Tanpa Micin dan Pemanis Buatan</h1>
                <h2 class="subheading mb-4">Resep Tradisi, Rasa Tak Terganti</h2>
                <p><a href="#" class="btn btn-primary">Lihat Detail</a></p>
              </div>
            </div>
          </div>
        </div>

        @foreach($sliders as $slider)
          <div class="slider-item" style="background-image: url('{{ asset('storage/' . $slider->image) }}');">
            <div class="overlay"></div>
            <div class="container">
              <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
                <div class="col-md-12 ftco-animate text-center">
                  <h1 class="mb-2">{{ $slider->name }}</h1>
                  <h2 class="subheading mb-4">Rekomendasi Terbaik Minggu Ini!</h2>
                  <p><a href="#" class="btn btn-primary">Pesan Sekarang - Rp {{ number_format($slider->price) }}</a></p>
                </div>
              </div>
            </div>
          </div>
        @endforeach

      </div>
    </section>

    <section class="ftco-section">
      <div class="container">
        <div class="row no-gutters ftco-services">
          <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services mb-md-0 mb-4">
              <div class="icon bg-color-1 active d-flex justify-content-center align-items-center mb-2">
                <span class="flaticon-shipped"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Bebas Ongkir</h3>
                <span>Belanja 500.000</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services mb-md-0 mb-4">
               <div class="icon bg-color-2 d-flex justify-content-center align-items-center mb-2">
                <span class="flaticon-diet"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Bebas micin</h3>
                <span>Resep Tradisi</span>
              </div>
            </div>
          </div>
          <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services mb-md-0 mb-4">
              <div class="icon bg-color-3 d-flex justify-content-center align-items-center mb-2">
                <span class="flaticon-award"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Kualitas Terbaik</h3>
                <span>Kualitas Kue</span>
              </div>
            </div>
          </div>
           <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services mb-md-0 mb-4">
              <div class="icon bg-color-4 d-flex justify-content-center align-items-center mb-2">
                <span class="flaticon-customer-service"></span>
              </div>
              <div class="media-body">
                <h3 class="heading">Bantuan</h3>
                <span>Layanan 24 Jam</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-category ftco-no-pt">
      <div class="container">
        <div class="row">
          <div class="col-md-8">
            <div class="row">
              <div class="col-md-6 order-md-last align-items-stretch d-flex">
                <div class="category-wrap-2 ftco-animate img align-self-stretch d-flex" style="background-image: url('{{ asset('images/pastel1.jpg') }}');">
                  <div class="text text-center">
                    <h2>Gorengan</h2>
                    <p><a href="#" class="btn btn-primary">Belanja Sekarang</a></p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="category-wrap ftco-animate img mb-4 d-flex align-items-end" style="background-image: url('{{ asset('images/putu-ayu.jpg') }}');">
                  <div class="text px-3 py-1">
                    <h2 class="mb-0"><a href="#">Kue Kukus</a></h2>
                  </div>
                </div>
                <div class="category-wrap ftco-animate img d-flex align-items-end" style="background-image: url('{{ asset('images/kue-lapis.jpg') }}');">
                  <div class="text px-3 py-1">
                    <h2 class="mb-0"><a href="#">Kue Basah</a></h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="category-wrap ftco-animate img mb-4 d-flex align-items-end" style="background-image: url('{{ asset('images/bolu.jpg') }}');">
              <div class="text px-3 py-1">
                <h2 class="mb-0"><a href="#">Bolu</a></h2>
              </div>
            </div>
            <div class="category-wrap ftco-animate img d-flex align-items-end" style="background-image: url('{{ asset('images/kue-raya.jpg') }}');">
              <div class="text px-3 py-1">
                <h2 class="mb-0"><a href="#">Kue Raya</a></h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    @if($bestSellers->count() > 0)
      <section class="ftco-section bg-light">
          <div class="container">
              <div class="row justify-content-center mb-3 pb-3">
                  <div class="col-md-12 heading-section text-center ftco-animate">
                      <span class="subheading" style="color: #ff0055; font-weight: bold;">Hot Items</span>
                      <h2 class="mb-4">Produk Terlaris 🔥</h2>
                      <p>Paling banyak dicari minggu ini!</p>
                  </div>
              </div>
              <div class="row">
                  @foreach($bestSellers as $product)
                      <div class="col-md-6 col-lg-3 ftco-animate">
                          <div class="product">
                              <a href="#" class="img-prod">
                                  <img class="img-fluid" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                  <span class="status" style="position: absolute; top: 10px; left: 10px; background: #ffc107; color: #000; padding: 2px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;">BEST SELLER</span>
                                  <div class="overlay"></div>
                              </a>
                              <div class="text py-3 pb-4 px-3 text-center">
                                  <h3><a href="#">{{ $product->name }}</a></h3>
                                  <div class="d-flex">
                                      <div class="pricing">
                                          <p class="price"><span class="price-sale">Rp {{ number_format($product->price, 0, ',', '.') }}</span></p>
                                      </div>
                                  </div>
                                  <div class="bottom-area d-flex px-3">
                                      <div class="m-auto d-flex">
                                          <a href="#" class="buy-now d-flex justify-content-center align-items-center mx-1"
                                            onclick="addToCart(this); return false;"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-img="{{ asset('storage/' . $product->image) }}">
                                              <span><i class="ion-ios-cart"></i></span>
                                          </a>
                                          <a href="#" class="heart d-flex justify-content-center align-items-center btn-love"
                                            onclick="tambahKeFavorit(this); return false;"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->price }}"
                                            data-img="{{ asset('storage/' . $product->image) }}">
                                              <span><i class="ion-ios-heart"></i></span>
                                          </a>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  @endforeach
              </div>
          </div>
      </section>
    @endif

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-3 pb-3">
                <div class="col-md-12 heading-section text-center ftco-animate">
                    <span class="subheading">Menu Lengkap</span>
                    <h2 class="mb-4">Aneka Kue</h2>
                </div>
            </div>
            <div class="row">
                @foreach($products as $product)
                    <div class="col-md-6 col-lg-3 ftco-animate">
                        <div class="product">
                            <a href="#" class="img-prod">
                                <img class="img-fluid" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                <div class="overlay"></div>
                            </a>
                            <div class="text py-3 pb-4 px-3 text-center">
                                <h3><a href="#">{{ $product->name }}</a></h3>
                                <div class="d-flex">
                                    <div class="pricing">
                                        <p class="price"><span class="price-sale">Rp {{ number_format($product->price, 0, ',', '.') }}</span></p>
                                    </div>
                                </div>
                                <div class="bottom-area d-flex px-3">
                                    <div class="m-auto d-flex">
                                        <a href="#" class="buy-now d-flex justify-content-center align-items-center mx-1"
                                          onclick="addToCart(this); return false;"
                                          data-id="{{ $product->id }}"
                                          data-name="{{ $product->name }}"
                                          data-price="{{ $product->price }}"
                                          data-img="{{ asset('storage/' . $product->image) }}">
                                            <span><i class="ion-ios-cart"></i></span>
                                        </a>
                                        <a href="#" class="heart d-flex justify-content-center align-items-center btn-love"
                                          onclick="tambahKeFavorit(this); return false;"
                                          data-id="{{ $product->id }}"
                                          data-name="{{ $product->name }}"
                                          data-price="{{ $product->price }}"
                                          data-img="{{ asset('storage/' . $product->image) }}">
                                            <span><i class="ion-ios-heart"></i></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ftco-section testimony-section">
      <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 heading-section ftco-animate text-center">
            <span class="subheading">Testimoni</span>
            <h2 class="mb-4">Apa yang dikatakan Customer Kami?</h2>
          </div>
        </div>
        <div class="row ftco-animate">
          <div class="col-md-12">
            <div class="carousel-testimony owl-carousel">
              <div class="item">
                <div class="testimony-wrap p-4 pb-5">
                  <div class="user-img mb-5" style="background-image: url('{{ asset('images/orang5.jpg') }}')">
                    <span class="quote d-flex align-items-center justify-content-center"><i class="icon-quote-left"></i></span>
                  </div>
                  <div class="text text-center">
                    <p class="mb-5 pl-4 line">Kuenya enak banget dan selalu fresh! Risolnya gurih.</p>
                    <p class="name">Ronald</p>
                    <span class="position">Karyawan</span>
                  </div>
                </div>
              </div>
              </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-no-pt ftco-no-pb py-5 bg-light">
      <div class="container py-4">
        <div class="row d-flex justify-content-center py-5">
          <div class="col-md-6">
            <h2 style="font-size: 22px" class="mb-0">Dapatkan Promo & Info Menarik</h2>
            <span>Promo Spesial & Update Langsung ke Email Inbox Anda</span>
          </div>
          <div class="col-md-6 d-flex align-items-center">
            <form action="#" class="subscribe-form">
              <div class="form-group d-flex">
                <input type="text" class="form-control" placeholder="Masukkan Alamat Email Anda">
                <input type="submit" value="Subscribe" class="submit px-3">
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

@endsection