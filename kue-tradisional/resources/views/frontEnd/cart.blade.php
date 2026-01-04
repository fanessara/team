@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('{{ asset('images/kuetampilann1.jpg') }}');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs">
            <span class="mr-2"><a href="{{ route('home') }}">Beranda</a></span> 
            <span>Keranjang</span>
        </p>
        <h1 class="mb-0 bread">Keranjang Belanja</h1>
      </div>
    </div>
  </div>
</div>

<section class="ftco-section ftco-cart">
  <div class="container">
    
    @if(isset($order) && $order->items->count() > 0)
    
    <div class="row">
      <div class="col-md-12 ftco-animate">
        <div class="cart-list">
          <table class="table">
            <thead class="thead-primary">
              <tr class="text-center">
                <th>&nbsp;</th> <th>&nbsp;</th> <th>Nama Kue</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr class="text-center">
                    <td class="product-remove">
                        <a href="{{ route('cart.remove', $item->id) }}" onclick="return confirm('Yakin hapus kue ini?')">
                            <span class="ion-ios-close"></span>
                        </a>
                    </td>
                    
                    <td class="image-prod">
                        <div class="img" style="background-image:url({{ asset('storage/' . $item->product->image) }});"></div>
                    </td>
                    
                    <td class="product-name">
                        <h3>{{ $item->product_name }}</h3>
                        <p class="small text-muted">Stok Tersedia</p>
                    </td>
                    
                    <td class="price">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    
                    <td class="quantity">
                      <div class="input-group mb-3 d-flex justify-content-center">
                          <span class="input-group-btn mr-2">
                              <a href="{{ route('cart.update', ['id' => $item->id, 'action' => 'minus']) }}" class="btn btn-outline-secondary px-3" style="border-radius: 4px;">
                                  <i class="ion-ios-remove"></i>
                              </a>
                          </span>
                          
                          <input type="text" name="quantity" class="quantity form-control input-number" value="{{ $item->quantity }}" min="1" max="100" readonly style="text-align: center;">
                          
                          <span class="input-group-btn ml-2">
                              <a href="{{ route('cart.update', ['id' => $item->id, 'action' => 'plus']) }}" class="btn btn-outline-secondary px-3" style="border-radius: 4px;">
                                  <i class="ion-ios-add"></i>
                              </a>
                          </span>
                      </div>
                  </td>
                    
                    <td class="total">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    
    <div class="row justify-content-center">
      
      <div class="col-lg-6 mt-5 cart-wrap ftco-animate">
        <div class="cart-total mb-3">
            <h3>Estimasi Biaya Pengiriman</h3>
            <p>Pilih kecamatan untuk cek perkiraan ongkir</p>
            <form action="#" class="info">
                <div class="form-group">
                    <label for="">Wilayah Pengiriman</label>
                    <div class="select-wrap">
                        <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                        
                        <select id="cek_ongkir" class="form-control" onchange="hitungOngkir()">
                            <option value="" data-price="0">Pilih Lokasi...</option>
                            
                            @foreach($shippingRates as $rate)
                                <option value="{{ $rate->location }}" data-price="{{ $rate->price }}">
                                    {{ $rate->location }} - Rp {{ number_format($rate->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                            
                        </select>
                    </div>
                </div>
            </form>
        </div>
      </div>

      <div class="col-lg-4 mt-5 cart-wrap ftco-animate">
        <div class="cart-total mb-3">
          <h3>Total Belanja</h3>
          
          <p class="d-flex">
            <span>Subtotal</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
          </p>
          
          <p class="d-flex">
            <span>Pengantaran</span>
            <span id="cart-ongkir">Rp 0</span>
          </p>
          
          <hr>
          
          <p class="d-flex total-price">
            <span>Total Bayar</span>
            <span id="cart-total">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
          </p>
        </div>
        
        <p>
            <a href="{{ route('checkout') }}" class="btn btn-primary py-3 px-4">
                Lanjut ke Pembayaran
            </a>
        </p>
      </div>
    </div>

    @else
    <div class="row mt-5">
        <div class="col-12 text-center">
            <span class="icon-shopping_cart display-4 mb-4 d-block text-muted"></span>
            <h3 class="mb-4">Keranjangmu Masih Kosong 😔</h3>
            <p>Yuk isi dengan kue-kue enak kami!</p>
            <a href="{{ route('shop') }}" class="btn btn-primary py-3 px-4">Belanja Sekarang</a>
        </div>
    </div>
    @endif

  </div>
</section>

@endsection

@push('scripts')
<script>
    function hitungOngkir() {
        // 1. Ambil Subtotal Murni dari PHP (Server Side)
        let subtotal = {{ isset($order) ? $order->total_price : 0 }};

        // 2. Ambil Harga Ongkir dari Dropdown
        let dropdown = document.getElementById("cek_ongkir");
        let ongkir = 0;

        // Cek apakah user sudah memilih opsi (index > 0)
        if (dropdown.selectedIndex > 0) {
            let selectedOption = dropdown.options[dropdown.selectedIndex];
            // Baca atribut data-price yang kita pasang di HTML
            ongkir = parseInt(selectedOption.getAttribute('data-price')) || 0;
        }

        // 3. Hitung Total Akhir
        let totalAkhir = subtotal + ongkir;

        // 4. Update Tampilan HTML (Format Rupiah)
        document.getElementById("cart-ongkir").innerText = "Rp " + ongkir.toLocaleString('id-ID');
        document.getElementById("cart-total").innerText = "Rp " + totalAkhir.toLocaleString('id-ID');
    }
</script>
@endpush