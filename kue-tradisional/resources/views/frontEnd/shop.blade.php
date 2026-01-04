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
                    <li>
                        <a href="{{ route('shop') }}" 
                           class="{{ !request('category') ? 'active' : '' }}">
                           Semua
                        </a>
                    </li>
                    
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('shop', ['category' => $category->slug]) }}"
                           class="{{ request('category') == $category->slug ? 'active' : '' }}">
                           {{ $category->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="row">
          @forelse($products as $product)
          <div class="col-md-6 col-lg-3 ftco-animate">
            <div class="product">
              <a href="#" class="img-prod">
                <img class="img-fluid" 
                     src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}"
                     style="height: 200px; object-fit: cover;">
                
                @if($product->is_best_seller)
                    <span class="status" style="background: #ffc107; color:#000;">Best Seller</span>
                @endif
                
                <div class="overlay"></div>
              </a>
              
              <div class="text py-3 pb-4 px-3 text-center">
                <h3><a href="#">{{ $product->name }}</a></h3>
                <div class="d-flex">
                  <div class="pricing">
                    <p class="price">
                        <span class="price-sale">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </p>
                  </div>
                </div>
                
                <div class="bottom-area d-flex px-3">
                  <div class="m-auto d-flex">
                    <a href="#" class="add-to-cart d-flex justify-content-center align-items-center text-center">
                      <span><i class="ion-ios-menu"></i></span>
                    </a>
                    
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
          @empty
            <div class="col-12 text-center">
                <h3>Produk tidak ditemukan di kategori ini. 😔</h3>
            </div>
          @endforelse
        </div>
        
        <div class="row mt-5">
          <div class="col text-center">
            <div class="block-27">
              {{ $products->appends(request()->input())->links() }}
            </div>
          </div>
        </div>

      </div>
    </section>

    <style>
        .block-27 nav .pagination {
            justify-content: center;
        }
        .block-27 .page-item.active .page-link {
            background: #ff0055;
            border-color: #ff0055;
            color: #fff;
        }
        .block-27 .page-link {
            color: #000;
            margin: 0 5px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            line-height: 40px;
            padding: 0;
            text-align: center;
            border: 1px solid #e6e6e6;
        }
    </style>

@endsection
