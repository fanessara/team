@extends('layouts.app')

@section('title', 'Keranjang - Pondok Kue')

@section('content')
    <div class="hero-wrap hero-bread" style="background-image: url('{{ asset('images/kuetampilann1.jpg') }}');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
            <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('home') }}">Beranda</a></span> <span>Keranjang</span></p>
            <h1 class="mb-0 bread">Keranjang Belanja</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section ftco-cart">
      <div class="container">
        <div class="row">
          <div class="col-md-12 ftco-animate">
            <div class="cart-list">
              <table class="table">
                <thead class="thead-primary">
                  <tr class="text-center">
                    <th>&nbsp;</th>
                    <th>&nbsp;</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody id="cart-table-body">
                    <tr>
                        <td colspan="6" class="text-center">Memuat keranjang...</td>
                    </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        
        <div class="row justify-content-end">
          <div class="col-lg-4 mt-5 cart-wrap ftco-animate">
            <div class="cart-total mb-3">
              <h3>Total Keranjang</h3>
              <p class="d-flex">
                <span>Subtotal</span>
                <span id="cart-subtotal">Rp 0</span>
              </p>
              <p class="d-flex">
                <span>Pengiriman</span>
                <span>Rp 0 (Ambil Sendiri)</span>
              </p>
              <hr>
              <p class="d-flex total-price">
                <span>Total</span>
                <span id="cart-total">Rp 0</span>
              </p>
            </div>
            <p><a href="{{ route('checkout') }}" class="btn btn-primary py-3 px-4">Lanjut Pembayaran</a></p>
          </div>
        </div>
      </div>
    </section>

    @push('scripts')
    <script>
        // Script sederhana untuk mengambil data dari LocalStorage dan menampilkannya di tabel
        document.addEventListener('DOMContentLoaded', function() {
            displayCart();
        });

        function displayCart() {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            let tbody = document.getElementById('cart-table-body');
            let html = '';
            let total = 0;

            if(cart.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">Keranjang masih kosong</td></tr>';
                return;
            }

            cart.forEach((item, index) => {
                let subtotal = item.price * item.quantity;
                total += subtotal;
                
                // Perbaiki path gambar jika belum ada 'images/'
                let imgPath = item.image; 
                // Karena di home.blade.php kita simpan path lengkap, kita pakai langsung.
                // Note: Pastikan di JS home.blade.php asset('') nya benar.
                
                html += `
                <tr class="text-center">
                    <td class="product-remove"><a href="#" onclick="removeItem(${index})"><span class="ion-ios-close"></span></a></td>
                    <td class="image-prod"><div class="img" style="background-image:url({{ asset('') }}${imgPath});"></div></td>
                    <td class="product-name"><h3>${item.name}</h3></td>
                    <td class="price">Rp ${item.price}</td>
                    <td class="quantity">
                        <div class="input-group mb-3">
                            <input type="number" name="quantity" class="quantity form-control input-number" value="${item.quantity}" min="1" max="100">
                        </div>
                    </td>
                    <td class="total">Rp ${subtotal}</td>
                </tr>
                `;
            });

            tbody.innerHTML = html;
            document.getElementById('cart-subtotal').innerText = 'Rp ' + total;
            document.getElementById('cart-total').innerText = 'Rp ' + total;
        }

        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            cart.splice(index, 1);
            localStorage.setItem('myCart', JSON.stringify(cart));
            displayCart();
            updateCartCountUI(); // Fungsi global dari app.blade.php
        }
    </script>
    @endpush
@endsection