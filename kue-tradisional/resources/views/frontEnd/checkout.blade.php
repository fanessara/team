@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('{{ asset('images/kuesus.jpeg') }}');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Beranda</a></span> <span>Checkout</span></p>
        <h1 class="mb-0 bread">Pembayaran</h1>
      </div>
    </div>
  </div>
</div>

<section class="ftco-section">
  <div class="container">
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.store') }}" method="POST" class="billing-form">
      @csrf 
      
      <div class="row justify-content-center">
        <div class="col-xl-7 ftco-animate">
            <h3 class="mb-4 billing-heading">Detail Pengiriman</h3>
            <div class="row align-items-end">
              
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Depan</label>
                  <input type="text" name="first_name" class="form-control" placeholder="Budi" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Belakang</label>
                  <input type="text" name="last_name" class="form-control" placeholder="Santoso" required>
                </div>
              </div>
              
              <div class="w-100"></div>
              
              <div class="col-md-12">
                <div class="form-group">
                  <label>Wilayah Pengiriman (Kecamatan/Kota)</label>
                  <div class="select-wrap">
                    <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                    
                    <select name="city" id="shipping_location" class="form-control" onchange="updateTotalRealtime()" required>
                      <option value="" data-price="0" disabled selected>Pilih Wilayah...</option>
                      
                      @foreach($shippingRates as $rate)
                        <option value="{{ $rate->location }}" data-price="{{ $rate->price }}">
                            {{ $rate->location }} - Rp {{ number_format($rate->price, 0, ',', '.') }}
                        </option>
                      @endforeach
                      
                    </select>
                  </div>
                </div>
              </div>
              
              <div class="w-100"></div>
              
              <div class="col-md-12">
                <div class="form-group">
                  <label>Alamat Lengkap</label>
                  <input type="text" name="address" class="form-control" placeholder="Nama Jalan, Nomor Rumah, RT/RW" required>
                </div>
              </div>
              
              <div class="w-100"></div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label>No. WhatsApp</label>
                  <input type="text" name="phone" class="form-control" placeholder="08..." required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                    <label>Email (Opsional)</label>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com">
                </div>
            </div>
              
            </div>
        </div>

        <div class="col-xl-5">
          <div class="row mt-5 pt-3">
            <div class="col-md-12 d-flex mb-5">
              <div class="cart-detail cart-total p-3 p-md-4">
                <h3 class="billing-heading mb-4">Rincian Pembayaran</h3>
                
                <p class="d-flex">
                  <span>Subtotal</span>
                  <span id="display-subtotal">Rp 0</span>
                </p>
                <p class="d-flex">
                  <span>Ongkos Kirim</span>
                  <span id="display-ongkir">Rp 0</span>
                </p>
                <hr />
                <p class="d-flex total-price">
                  <span>Total Bayar</span>
                  <span id="display-total">Rp 0</span>
                </p>
              </div>
            </div>
            
            <div class="col-md-12">
              <div class="cart-detail p-3 p-md-4">
                <h3 class="billing-heading mb-4">Metode Pembayaran</h3>
                <div class="form-group">
                  <div class="col-md-12">
                    <div class="radio">
                       <label><input type="radio" name="payment_method" value="transfer" checked class="mr-2"> Transfer Bank / QRIS</label>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                    <div class="col-md-12">
                        <div class="radio">
                           <label><input type="radio" name="payment_method" value="cod" class="mr-2"> Bayar Ditempat (COD)</label>
                        </div>
                    </div>
                </div>
                
                <p>
                    <button type="submit" class="btn btn-primary py-3 px-4 w-100">
                        Buat Pesanan & Chat Admin
                    </button>
                </p>
              </div>
            </div>
          </div>
        </div> 
      </div>
    </form>
    </div>
</section>

@endsection

@push('scripts')
<script>
    // 1. Ambil Subtotal Murni dari Database PHP
    // (Kita ambil items->sum('subtotal') untuk memastikan harga murni barang)
    const subtotalAsli = {{ $order->items->sum('subtotal') }};

    document.addEventListener("DOMContentLoaded", function () {
        // 2. Jalankan perhitungan saat halaman pertama kali dibuka
        updateTotalRealtime();
    });

    function updateTotalRealtime() {
        // Ambil Elemen Dropdown
        let dropdown = document.getElementById("shipping_location");
        
        // Ambil Ongkir dari atribut data-price
        // Kalau belum pilih (index -1 atau 0), anggap 0
        let ongkir = 0;
        if(dropdown.selectedIndex > 0) {
            let selectedOption = dropdown.options[dropdown.selectedIndex];
            ongkir = parseInt(selectedOption.getAttribute('data-price')) || 0;
        }

        // Hitung Total
        let totalAkhir = subtotalAsli + ongkir;

        // Render ke HTML (Format Rupiah)
        document.getElementById("display-subtotal").innerText = formatRupiah(subtotalAsli);
        document.getElementById("display-ongkir").innerText = formatRupiah(ongkir);
        document.getElementById("display-total").innerText = formatRupiah(totalAkhir);
    }

    // Helper Function biar rapi (Rp 15.000)
    function formatRupiah(angka) {
        return "Rp " + angka.toLocaleString('id-ID');
    }
</script>
@endpush