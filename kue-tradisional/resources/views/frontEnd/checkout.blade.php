@extends('layouts.app')

@section('title', 'Pembayaran - Pondok Kue')

@section('content')
    <div class="hero-wrap hero-bread" style="background-image: url('{{ asset('images/kue sus.jpeg') }}');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Beranda</a></span> <span>Pembayaran</span></p>
            <h1 class="mb-0 bread">Pembayaran</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
      <div class="container">
        <form action="#" class="billing-form"> <div class="row justify-content-center">
              <div class="col-xl-7 ftco-animate">
                  <h3 class="mb-4 billing-heading">Detail Pengiriman</h3>
                  <div class="row align-items-end">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="firstname">Nama Depan</label>
                        <input type="text" class="form-control" name="first_name" placeholder="">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="lastname">Nama Belakang</label>
                        <input type="text" class="form-control" name="last_name" placeholder="">
                      </div>
                    </div>
                    <div class="w-100"></div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="country">Kecamatan</label>
                        <div class="select-wrap">
                          <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                          <select name="district" id="" class="form-control">
                            <option value="Medan Amplas">Medan Amplas</option>
                            <option value="Medan Area">Medan Area</option>
                            <option value="Medan Tembung">Medan Tembung</option>
                            <option value="Medan Denai">Medan Denai</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="w-100"></div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label for="streetaddress">Alamat Lengkap</label>
                        <input type="text" class="form-control" name="address" placeholder="Nama Jalan, Nomor Rumah">
                      </div>
                    </div>
                    <div class="w-100"></div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="phone">No WhatsApp</label>
                        <input type="text" class="form-control" name="phone" placeholder="08...">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label for="emailaddress">Email</label>
                        <input type="text" class="form-control" name="email" placeholder="">
                      </div>
                    </div>
                  </div>
              </div>
              
              <div class="col-xl-5">
                <div class="row mt-5 pt-3">
                  <div class="col-md-12 d-flex mb-5">
                    <div class="cart-detail cart-total p-3 p-md-4">
                      <h3 class="billing-heading mb-4">Total Belanja</h3>
                      <p class="d-flex total-price">
                        <span>Total</span>
                        <span id="checkout-total">Rp 0</span>
                      </p>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="cart-detail p-3 p-md-4">
                      <h3 class="billing-heading mb-4">Metode Pembayaran</h3>
                      <div class="form-group">
                        <div class="col-md-12">
                          <div class="radio">
                             <label><input type="radio" name="payment_method" value="transfer" class="mr-2"> Transfer Bank</label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="col-md-12">
                          <div class="radio">
                             <label><input type="radio" name="payment_method" value="cod" class="mr-2" checked> Bayar di Tempat (COD)</label>
                          </div>
                        </div>
                      </div>
                      <p><button type="submit" class="btn btn-primary py-3 px-4">Buat Pesanan</button></p>
                    </div>
                  </div>
                </div>
              </div> </div>
        </form>
      </div>
    </section>

    @push('scripts')
    <script>
        // Ambil total harga dari localStorage untuk ditampilkan
        document.addEventListener('DOMContentLoaded', function() {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            let total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            document.getElementById('checkout-total').innerText = 'Rp ' + total;
        });
    </script>
    @endpush
@endsection