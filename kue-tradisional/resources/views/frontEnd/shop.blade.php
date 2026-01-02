@extends('layouts.app')

@section('title', 'Belanja - Pondok Kue')

@section('content')
    <div class="hero-wrap hero-bread" style="background-image: url('{{ asset('images/kuetampilan2.jpg') }}');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Beranda</a></span> <span>Belanja</span></p>
            <h1 class="mb-0 bread">Menu Kue Tradisional</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
      <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-10 mb-5 text-center">
                <ul class="product-category">
                    <li><a href="#" class="active">Semua</a></li>
                    <li><a href="#">Kue Basah</a></li>
                    <li><a href="#">Kue Kering</a></li>
                    <li><a href="#">Gorengan</a></li>
                </ul>
            </div>
        </div>

        <div class="row">
          <div class="col-md-6 col-lg-3 ftco-animate">
            <div class="product">
              <a href="{{ route('product.single') }}" class="img-prod">
                <img class="img-fluid" src="{{ asset('images/nastar2.jpg') }}" alt="Nastar">
                <div class="overlay"></div>
              </a>
              <div class="text py-3 pb-4 px-3 text-center">
                <h3><a href="#">Nastar</a></h3>
                <div class="d-flex">
                  <div class="pricing">
                    <p class="price"><span class="mr-2 price-dc">Rp.120.000</span><span class="price-sale">Rp.100.000</span></p>
                  </div>
                </div>
                <div class="bottom-area d-flex px-3">
                  <div class="m-auto d-flex">
                    <a href="#" class="add-to-cart d-flex justify-content-center align-items-center text-center">
                      <span><i class="ion-ios-menu"></i></span>
                    </a>
                    <a href="#" class="buy-now d-flex justify-content-center align-items-center mx-1 btn-add-cart" 
                       data-id="99" data-name="Nastar" data-price="100000" data-img="images/nastar2.jpg">
                      <span><i class="ion-ios-cart"></i></span>
                    </a>
                    <a href="#" class="heart d-flex justify-content-center align-items-center btn-add-love">
                      <span><i class="ion-ios-heart"></i></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 col-lg-3 ftco-animate">
            <div class="product">
              <a href="{{ route('product.single') }}" class="img-prod">
                <img class="img-fluid" src="{{ asset('images/kue sus.jpeg') }}" alt="Sus">
                <div class="overlay"></div>
              </a>
              <div class="text py-3 pb-4 px-3 text-center">
                <h3><a href="#">Sus</a></h3>
                <div class="d-flex">
                  <div class="pricing">
                    <p class="price"><span>Rp.2.500</span></p>
                  </div>
                </div>
                <div class="bottom-area d-flex px-3">
                   <div class="m-auto d-flex">
                    <a href="#" class="add-to-cart d-flex justify-content-center align-items-center text-center">
                      <span><i class="ion-ios-menu"></i></span>
                    </a>
                    <a href="#" class="buy-now d-flex justify-content-center align-items-center mx-1 btn-add-cart" 
                       data-id="1" data-name="Kue Sus" data-price="2500" data-img="images/kue sus.jpeg">
                      <span><i class="ion-ios-cart"></i></span>
                    </a>
                    <a href="#" class="heart d-flex justify-content-center align-items-center btn-add-love">
                      <span><i class="ion-ios-heart"></i></span>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

          </div>
        
        <div class="row mt-5">
          <div class="col text-center">
            <div class="block-27">
              <ul>
                <li><a href="#">&lt;</a></li>
                <li class="active"><span>1</span></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">&gt;</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
@endsection