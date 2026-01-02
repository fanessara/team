<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title', 'Pondok Kue')</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('css/open-iconic-bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/aos.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/ionicons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/jquery.timepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/icomoon.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

    <style>
        body .services .icon, body .media .icon {
            background-color: #ffffff !important;
            background: #ffffff !important;
            border: 2px solid #ff0055 !important;
            color: inherit !important;
        }
        body .services .icon span, body .services .icon i, body .services .icon span::before {
            color: #ff0055 !important;
            fill: #ff0055 !important;
            -webkit-text-fill-color: #ff0055 !important;
            opacity: 1 !important;
            text-shadow: none !important;
        }
        body .services:hover .icon {
            background-color: #ff0055 !important;
            border-color: #ff0055 !important;
            transform: scale(1.1);
            transition: all 0.3s ease;
        }
        body .services:hover .icon span, body .services:hover .icon span::before {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }
    </style>
</head>
<body class="goto-here">

    <div class="py-1" style="background-color: #145c38 !important; border-bottom: 1px solid rgba(255,255,255,0.1); color: #ffffff !important;">
        <div class="container">
            <div class="row no-gutters d-flex align-items-center px-md-0" style="height: 40px;">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex justify-content-between align-items-center">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                                <span class="icon-phone2" style="color: #ffffff !important; font-size: 14px;"></span>
                            </div>
                            <span class="text" style="color: #ffffff !important; font-size: 12px; font-weight: 500;">+628975657350</span>
                            <span class="mx-3" style="color: rgba(255,255,255,0.3);">|</span>
                            <div class="icon mr-2 d-flex justify-content-center align-items-center">
                                <span class="icon-paper-plane" style="color: #ffffff !important; font-size: 14px;"></span>
                            </div>
                            <span class="text" style="color: #ffffff !important; font-size: 12px; font-weight: 500;">dfani6227@gmail.com</span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right justify-content-end">
                            <span class="text" style="color: #f1f8e9 !important; font-weight: 600 !important; font-style: italic; letter-spacing: 1px; font-size: 13px;">
                                Pesan Kue Tradisional Favoritmu dengan Mudah
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">PONDOK KUE</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a href="{{ route('home') }}" class="nav-link">Beranda</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Belanja</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown04">
                            <a class="dropdown-item" href="#">Belanja</a>
                            <a class="dropdown-item" href="#">Favorit</a>
                            <a class="dropdown-item" href="{{ route('cart') }}">Keranjang</a>
                            <a class="dropdown-item" href="#">Pembayaran</a>
                        </div>
                    </li>
                    <li class="nav-item"><a href="#" class="nav-link">Tentang</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Kontak</a></li>
                    
                    <li class="nav-item cta cta-colored">
                        <a href="{{ route('cart') }}" class="nav-link">
                            <span class="icon-shopping_cart"></span>
                            <span id="cart-count">[0]</span>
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
                        <div class="mouse-wheel"><span class="ion-ios-arrow-up"></span></div>
                    </a>
                </div>
            </div>
            <div class="row mb-5">
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">PONDOK KUE</h2>
                        <p>Pondok Kue menawarkan aneka kue tradisional dengan cita rasa asli, diolah fresh setiap hari agar selalu enak dan layak dinikmati kapan saja.</p>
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
                            <li><a href="#" class="py-2 d-block">Belanja</a></li>
                            <li><a href="#" class="py-2 d-block">Tentang</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md">
                    <div class="ftco-footer-widget mb-4">
                        <h2 class="ftco-heading-2">Ada Pertanyaan?</h2>
                        <div class="block-23 mb-3">
                            <ul>
                                <li><span class="icon icon-map-marker"></span><span class="text">Jl. Kita Masih Panjang, Kota Medan, Sumatera Utara</span></li>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            updateCartCountUI(); 

            // Gunakan Event Delegation supaya JS tetap jalan walau elemen diload dinamis
            document.body.addEventListener('click', function(e) {
                
                // Handle Add to Cart
                if(e.target.closest('.btn-add-cart')) {
                    e.preventDefault();
                    const btn = e.target.closest('.btn-add-cart');
                    
                    const product = {
                        id: btn.getAttribute('data-id'),
                        name: btn.getAttribute('data-name'),
                        price: parseInt(btn.getAttribute('data-price')),
                        image: btn.getAttribute('data-img'),
                        quantity: 1
                    };

                    addToCart(product);

                    Swal.fire({
                        title: 'Berhasil Masuk Keranjang!',
                        text: `${product.name} telah ditambahkan.`,
                        imageUrl: `{{ asset('') }}${product.image}`, // Fix path gambar untuk SweetAlert
                        imageWidth: 100,
                        imageHeight: 100,
                        imageAlt: 'Product Image',
                        icon: 'success',
                        confirmButtonText: 'Lanjut Belanja',
                        confirmButtonColor: '#145c38',
                        showCancelButton: true,
                        cancelButtonText: 'Lihat Keranjang',
                        cancelButtonColor: '#d33'
                    }).then((result) => {
                        if (result.dismiss === Swal.DismissReason.cancel) {
                            window.location.href = "{{ route('cart') }}";
                        }
                    });
                }

                // Handle Love/Wishlist
                if(e.target.closest('.btn-add-love')) {
                    e.preventDefault();
                    const btn = e.target.closest('.btn-add-love');
                    const icon = btn.querySelector('i');
                    icon.style.color = 'red';
                    
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    Toast.fire({
                        icon: 'success',
                        title: `${btn.getAttribute('data-name')} masuk ke Favorit!`
                    });
                }
            });
        });

        function addToCart(product) {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            const existingProductIndex = cart.findIndex(item => item.id === product.id);

            if (existingProductIndex > -1) {
                cart[existingProductIndex].quantity += 1;
            } else {
                cart.push(product);
            }
            localStorage.setItem('myCart', JSON.stringify(cart));
            updateCartCountUI();
        }

        function updateCartCountUI() {
            let cart = JSON.parse(localStorage.getItem('myCart')) || [];
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement) {
                cartCountElement.innerText = `[${totalItems}]`;
            }
        }
    </script>
    
    @stack('scripts')
</body>
</html>