<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title -->
	<title>Khayal To Print</title>

	<!-- favicon -->
	<link rel="shortcut icon" type="image/png" href="{{ asset('assets/img/favicon.png')}}">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href='{{ asset ("assets/css/all.min.css")}}'>
	<!-- bootstrap -->
	<link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
	<!-- owl carousel -->
	<link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.css') }}">
	<!-- magnific popup -->
	<link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
	<!-- animate css -->
	<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
	<!-- mean menu css -->
	<link rel="stylesheet" href="{{ asset('assets/css/meanmenu.min.css') }}">
	<!-- main style -->
	<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
	<!-- responsive -->
	<link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">

	<style>
			#subscribeMessage {
				display: none;
				opacity: 0;
				transition: opacity 0.5s ease; /* ⏳ حركة ناعمة خلال نصف ثانية */
			}

			#subscribeMessage.show {
				display: block;
				opacity: 1;
			}
    </style>


	

</head>
<body>
	
	<!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
	
	<!-- header -->
	<div class="top-header-area" style="position: relative; background: black" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="/">
								<img src="{{ asset('assets/img/Untitled_design-removebg-preview.png') }}" 
								alt="Logo"> 

							</a>
						</div>
						<!-- logo -->






						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								

                                   <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li >
                                    <a  href="{{ route('login') }}">{{ __('  تسجيل دخول  ') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li >
                                    <a  href="{{ route('register') }}">{{ __('  مستخدم جديد  ') }}</a>
                                </li>
                            @endif
                        @else
                            <li >
                                  <a  href="#" >
                                    {{ Auth::user()->name }}
                                </a>
                            </li>


							<li >
                                    <a  href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        تسجيل خروج
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                
                             </li>
                        @endguest








							      <li><a href="#">   نحن وأنتم  </a>
									<ul class="sub-menu">
										<li><a href="/about">من نحن</a></li>
										<li><a href="/reviews">  آراء العملاء </a></li>
									</ul>
								  </li>
								  
								
								<li><a href="#">  الأقسام  </a>
									<ul class="sub-menu">
										@foreach ($sections as $item)

                                           <li><a href="/product/{{ $item->id }}">{{ $item-> name }} </a></li>

										@endforeach
									</ul>
								</li>

								{{-- <li><a href="/topselling">الأكثر مبيعًا</a></li> --}}
								<li><a href="/newproducts">	 	المنتجات الجديده </a></li>
								{{-- <li><a href="/addproduct">  إضافة منتج </a></li> --}}
								
								<li><a href="/product">المنتجات</a></li>
								<li><a href="/">الرئسيه</a></li>
								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="/cart"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->
	
	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>  البحث في جميع المنتجات الخاصه بنا  </h3>
							<form action="/search" method="post">
								@csrf
							      <input type="text" name="searchkey" placeholder=" ابحث عن المنتج  ">
							      <button type="submit">Search <i class="fas fa-search"></i></button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search area -->

	
{{-- <div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p>Fresh and Organic</p>
						<h1>Shop</h1>
					</div>
				</div>
			</div>
		</div>
	</div> --}}

	<!-- home page slider -->
	<div style="height: 200px;">

	</div>

<!-- end header -->

















@yield('content')




















<!-- footer -->

    <div class="footer-area mt-5">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title"> ماذا عنا   </h2>
						<p>  مرحبًا بكم في محل [ بيرد ]، وجهتكم الأولى لعالم الأناقة والراحة في عالم المفروشات
							 والستائر. نؤمن أن البيت ليس مجرد مكان للسكن،
							 بل لوحة فنية تُعبّر عن ذوقك وروحك. لذلك نقدم أرقى التصاميم
							 وأحدث الموديلات التي تجمع بين الفخامة والجودة والذوق الرفيع </p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">  تواصل معنا   </h2>
						<ul>
							<p>  ١٥ شارع عجمى السيد مع الناصر متفرع من،
								 شارع حسن رضوان، محافظة الغربية طنطا</p>
							<li><a href="https://www.facebook.com/mohamed.mostafa.722962">faceboock</a></li>
							<li>support@fruitkha.com</li>
							<a href="tel:+201064308005">01064308005</a> 
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title"> الصفحات   </h2>
						<ul>
							<li><a href="/section">  الأقسام  </a></li>
							<li><a href="/about">   عنا   </a></li>
							<li><a href="/product">المنتجات</a></li>
							<li><a href="/newproducts">	 	المنتجات الجديده </a></li>
							{{-- <li><a href="/topselling">الأكثر مبيعًا</a></li> --}}
								<li><a href="/productstable">   الادمن    </a></li>
								{{-- <li><a href="/productstable">   admin    </a></li> --}}
							<li><a href="/reviews">   آراء العملاء   </a></li>
						</ul>
					</div>
				</div>
			{{-- <div class="col-lg-3 col-md-6">
				<div class="footer-box subscribe">
					<h2 class="widget-title">اشترك معنا</h2>
					<p>ادخل بريدك الإلكتروني ليصلك أحدث العروض والمنتجات.</p>

							<form id="subscribeForm" method="POST">
								@csrf
								<input type="email" name="email" id="emailInput" placeholder="اكتب بريدك الإلكتروني" required>
								<button type="submit" id="subscribeButton">
									<i class="fas fa-paper-plane"></i> اشتراك
								</button>
							</form>

					<p id="subscribeMessage" style="display:none; margin-top:10px;"></p>
			    </div>
			</div> --}}
		</div>
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="text-center">
                      <p class="mb-0">© {{ date('Y') }} جميع الحقوق محفوظة | perde.com</p>
                </div>
				</div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
							<a href="#" target="_blank">
                                 <img src="{{ asset('assets/img/tiktok.png') }}" alt="TikTok" style="width:25px; height:25px;">
                            </a>
							<li><a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
							{{-- <li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li> --}}

                            

						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end copyright -->
	
	<!-- jquery -->
	<script src="{{ asset('assets/js/jquery-1.11.3.min.js')}}"></script>
	<!-- bootstrap -->
	<script src="{{ asset('assets/bootstrap/js/bootstrap.min.js')}}"></script>
	<!-- count down -->
	<script src="{{ asset('assets/js/jquery.countdown.js')}}"></script>
	<!-- isotope -->
	<script src="{{ asset('assets/js/jquery.isotope-3.0.6.min.js')}}"></script>
	<!-- waypoints -->
	<script src="{{ asset('assets/js/waypoints.js')}}"></script>
	<!-- owl carousel -->
	<script src="{{ asset('assets/js/owl.carousel.min.js')}}"></script>
	<!-- magnific popup -->
	<script src="{{ asset('assets/js/jquery.magnific-popup.min.js')}}"></script>
	<!-- mean menu -->
	<script src="{{ asset('assets/js/jquery.meanmenu.min.js')}}"></script>
	<!-- sticker js -->
	<script src="{{ asset('assets/js/sticker.js')}}"></script>
	<!-- main js -->
	<script src="{{ asset('assets/js/main.js')}}"></script>



	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const form = document.getElementById('subscribeForm');
			const message = document.getElementById('subscribeMessage');
			const emailInput = document.getElementById('emailInput');
			const button = document.getElementById('subscribeButton');

			form.addEventListener('submit', function (e) {
				e.preventDefault();

				const formData = new FormData(form);
				const token = form.querySelector('input[name="_token"]').value;

				button.disabled = true;
				const oldText = button.innerHTML;
				button.innerHTML = '⏳ جاري الإرسال...';

				fetch('{{ route("subscribe.store") }}', {
					method: 'POST',
					headers: {
						'X-CSRF-TOKEN': token,
						'Accept': 'application/json'
					},
					body: formData
				})
				.then(response => response.json())
				.then(data => {
					button.disabled = false;
					button.innerHTML = oldText;

					message.classList.add('show');
					message.style.color = (data.status === 'success') ? '#28a745' : 'red';
					message.textContent = (data.status === 'success')
						? data.message
						: '⚠️ هذا البريد موجود بالفعل أو حدث خطأ.';

					if (data.status === 'success') {
						emailInput.value = '';
					}

					// ✨ اختفاء تدريجي بعد 3 ثواني
					setTimeout(() => {
						message.classList.remove('show');
						setTimeout(() => message.style.display = 'none', 500); // ينتظر انتهاء الأنيميشن
					}, 3000);
				})
				.catch(() => {
					button.disabled = false;
					button.innerHTML = oldText;

					message.classList.add('show');
					message.style.color = 'red';
					message.textContent = '❌ حدث خطأ في الاتصال';

					setTimeout(() => {
						message.classList.remove('show');
						setTimeout(() => message.style.display = 'none', 500);
					}, 3000);
				});
			});
		});

</script>

</body>
</html>