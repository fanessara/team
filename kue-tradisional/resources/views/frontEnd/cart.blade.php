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
            <h3>Estimasi Ongkir</h3>
            <p>Pilih kecamatan untuk cek perkiraan harga</p>
            <form action="#" class="info">
                <div class="form-group">
                    <select id="cek_ongkir" class="form-control" onchange="cekEstimasiOngkir()">
                        <option value="0">Pilih Lokasi...</option>
                        <option value="15000">Medan (Rp 15.000)</option>
                        <option value="25000">Binjai (Rp 25.000)</option>
                        <option value="50000">Luar Kota (Rp 50.000)</option>
                    </select>
                </div>
            </form>
            <p id="hasil_estimasi" class="mt-2 font-weight-bold"></p>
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
            <span>(Hitung di Checkout)</span>
          </p>
          <hr>
          <p class="d-flex total-price">
            <span>Total Sementara</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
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
    // Script Sederhana untuk Cek Estimasi Ongkir (Visual Saja)
    function cekEstimasiOngkir() {
        let harga = document.getElementById('cek_ongkir').value;
        let output = document.getElementById('hasil_estimasi');
        if(harga > 0) {
            output.innerText = "Estimasi: Rp " + parseInt(harga).toLocaleString('id-ID');
        } else {
            output.innerText = "";
        }
    }
</script>
@endpush