<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pondok Kue - @yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ionicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="goto-here">

    <div class="py-1" style="background-color: #145c38 !important; border-bottom: 1px solid rgba(255,255,255,0.1); color: #ffffff !important;">
        <div class="container">
            <div class="row no-gutters d-flex align-items-center px-md-0" style="height: 40px;">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <span class="text">+628975657350</span>
                            <span class="mx-3" style="color: rgba(255,255,255,0.3);">|</span>
                            <span class="text">dfani6227@gmail.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Pondok Kue</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Belanja</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown04">
                            <a class="dropdown-item" href="{{ route('shop') }}">Belanja</a>
                            <a class="dropdown-item" href="{{ route('wishlist') }}">Favorit</a>
                            <a class="dropdown-item" href="{{ route('cart') }}">Keranjang</a>
                            <a class="dropdown-item" href="{{ route('checkout') }}">Pembayaran</a>
                        </div>
                    </li>
                    <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}"><a href="{{ route('about') }}" class="nav-link">Tentang</a></li>
                    <li class="nav-item {{ request()->routeIs('blog') ? 'active' : '' }}"><a href="{{ route('blog') }}" class="nav-link">Blog</a></li>
                    <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}" class="nav-link">Kontak</a></li>
                    
                    <li class="nav-item cta cta-colored">
                        <a href="{{ route('cart') }}" class="nav-link">
                            <span class="icon-shopping_cart"></span>
                            <span id="cart-count">
                                @php
                                    // LOGIKA PHP: Cek database saat halaman diload pertama kali
                                    $jumlahItem = 0;
                                    $sessionId = session()->getId();
                                    $order = \App\Models\Order::where('session_id', $sessionId)
                                                ->where('status', 'cart')
                                                ->first();
                                    
                                    if($order) {
                                        $jumlahItem = $order->items->sum('quantity');
                                    }
                                @endphp
                                [{{ $jumlahItem }}]
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="ftco-footer ftco-section">
      <div class="container">
        <div class="row">
          <div class="mouse">
            <a href="#" class="mouse-icon">
              <div class="mouse-wheel">
                <span class="ion-ios-arrow-up"></span>
              </div>
            </a>
          </div>
        </div>
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">PONDOK KUE</h2>
              <p>Pondok Kue menawarkan aneka kue tradisional dengan cita rasa asli, diolah fresh setiap hari.</p>
              <ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
                <li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
                <li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-5">
              <h2 class="ftco-heading-2">Menu</h2>
              <ul class="list-unstyled">
                <li><a href="{{ route('shop') }}" class="py-2 d-block">Belanja</a></li>
                <li><a href="{{ route('about') }}" class="py-2 d-block">Tentang</a></li>
                <li><a href="{{ route('contact') }}" class="py-2 d-block">Kontak Kami</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Ada Pertanyaan?</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><span class="icon icon-map-marker"></span><span class="text">Jl. Kita Masih Panjang, Medan</span></li>
                  <li><a href="#"><span class="icon icon-phone"></span><span class="text">+628975657350</span></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/jquery-migrate-3.0.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/jquery.stellar.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('js/aos.js') }}"></script>
    <script src="{{ asset('js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('js/scrollax.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        // 1. Fungsi Tambah Keranjang (Server Side / AJAX)
        // Ditaruh di sini biar bisa dipanggil dari Home, Shop, dll.
        function addToCart(el) {
            // Cek apakah el adalah objek HTML (tombol) atau ID langsung
            let productId;
            
            if (typeof el === 'object') {
                productId = el.getAttribute('data-id');
            } else {
                productId = el; // Kalau dipanggil addToCart(15)
            }

            fetch("{{ route('cart.add') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}" // Wajib di Laravel
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal koneksi ke server');
                }
                return response.json();
            })
            .then(data => {
                if(data.status === 'success') {
                    // Pakai SweetAlert biar keren
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Kue berhasil masuk keranjang',
                        showConfirmButton: false,
                        timer: 1500
                    });

                    // Update angka di Navbar secara Realtime
                    let cartIcon = document.getElementById('cart-count');
                    if(cartIcon) {
                        cartIcon.innerText = '[' + data.total_items + ']';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Gagal menambahkan barang. Coba refresh halaman.',
                });
            });
        }

        // 2. Fungsi Tambah Favorit (Masih LocalStorage - Tidak apa-apa)
        window.tambahKeFavorit = function(element) {
            var id = element.getAttribute('data-id');
            var name = element.getAttribute('data-name');
            var price = element.getAttribute('data-price');
            var img = element.getAttribute('data-img');

            var product = { id: id, name: name, price: price, image: img };
            var favorites = JSON.parse(localStorage.getItem('listFavorit')) || [];
            var existingIndex = favorites.findIndex(item => item.id === product.id);
            var icon = element.querySelector('i');

            if (existingIndex !== -1) {
                favorites.splice(existingIndex, 1);
                Swal.fire('Dihapus', name + ' dihapus dari Favorit.', 'info');
                if(icon) icon.style.color = '';
            } else {
                favorites.push(product);
                Swal.fire('Disukai!', name + ' masuk ke Favorit!', 'success');
                if(icon) icon.style.color = '#ff0055';
            }
            localStorage.setItem('listFavorit', JSON.stringify(favorites));
        }
    </script>
    
    @stack('scripts')
</body>
</html>