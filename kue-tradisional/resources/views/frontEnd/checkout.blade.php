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
    <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form" class="billing-form">
      @csrf <input type="hidden" name="cart_json" id="cart_json_input">

      <div class="row justify-content-center">
        <div class="col-xl-7 ftco-animate">
            <h3 class="mb-4 billing-heading">Detail Pengiriman</h3>
            <div class="row align-items-end">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Depan</label>
                  <input type="text" name="first_name" class="form-control" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Belakang</label>
                  <input type="text" name="last_name" class="form-control" required>
                </div>
              </div>
              
              <div class="w-100"></div>
              
              <div class="col-md-12">
                <div class="form-group">
                  <label>Wilayah Pengiriman (Kecamatan/Kota)</label>
                  <div class="select-wrap">
                    <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                    <select name="city" id="pilihan_lokasi" class="form-control" onchange="updateTotalDisplay()" required>
                      <option value="" disabled selected>Pilih Wilayah...</option>
                      <option value="medan">Medan Area (Rp 15.000)</option>
                      <option value="medan">Medan Amplas (Rp 15.000)</option>
                      <option value="medan">Medan Kota (Rp 15.000)</option>
                      <option value="binjai">Kota Binjai (Rp 25.000)</option>
                      <option value="luar">Luar Kota Lainnya (Rp 50.000)</option>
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
              
            </div>
        </div>

        <div class="col-xl-5">
          <div class="row mt-5 pt-3">
            <div class="col-md-12 d-flex mb-5">
              <div class="cart-detail cart-total p-3 p-md-4">
                <h3 class="billing-heading mb-4">Total Pembayaran</h3>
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
                       <label><input type="radio" name="payment_method" checked class="mr-2"> Transfer Bank / QRIS (Info di WA)</label>
                    </div>
                  </div>
                </div>
                
                <p>
                    <button type="submit" onclick="siapkanDataCheckout()" class="btn btn-primary py-3 px-4 w-100">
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
    document.addEventListener("DOMContentLoaded", function () {
        updateTotalDisplay();
    });

    // 1. Tampilkan Hitungan Total di Halaman (Visual Saja)
    function updateTotalDisplay() {
        let cart = JSON.parse(localStorage.getItem("keranjangBelanja")) || [];
        
        // Hitung Subtotal
        let subtotal = cart.reduce((acc, item) => acc + (item.price * item.quantity), 0);

        // Cek Pilihan Lokasi
        let dropdown = document.getElementById("pilihan_lokasi");
        let ongkir = 0;
        let selectedValue = dropdown.value;

        if (selectedValue === "medan") ongkir = 15000;
        else if (selectedValue === "binjai") ongkir = 25000;
        else if (selectedValue === "luar") ongkir = 50000;

        // Update Teks HTML
        document.getElementById("display-subtotal").innerText = "Rp " + subtotal.toLocaleString('id-ID');
        document.getElementById("display-ongkir").innerText = "Rp " + ongkir.toLocaleString('id-ID');
        document.getElementById("display-total").innerText = "Rp " + (subtotal + ongkir).toLocaleString('id-ID');
    }

    // 2. FUNGSI PENTING: Pindahkan Data LocalStorage ke Input Hidden Laravel
    function siapkanDataCheckout() {
        let cart = localStorage.getItem("keranjangBelanja");
        
        // Masukkan data JSON string ke dalam input hidden biar bisa dibaca Controller
        document.getElementById("cart_json_input").value = cart;

        // Opsional: Setelah klik, kita bisa bersihkan keranjang
        // localStorage.removeItem("keranjangBelanja"); 
        // Tapi saran saya, hapus keranjang HANYA kalau sukses redirect.
        // Karena ini submit form biasa, browser akan refresh.
        // Kita bisa pasang script penghapus di halaman "Success" nanti kalau mau.
    }
</script>
@endpush