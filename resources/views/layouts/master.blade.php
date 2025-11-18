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

			.site-logo img {
					width: 100px; 
					height: auto;
					position: relative;   /* مهم عشان نقدر نحرك الصورة */
                    top: -20px;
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
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="/">
								<img src="{{ asset('assets/img/logo1.png') }}" 
								alt="logo"> 

							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								

                                   
                        <!-- Authentication Links -->
                            @guest
                                {{-- لو المستخدم مش داخل --}}
                                @if (Route::has('login'))
                                   <li>
                                        <a href="{{ route('login') }}">تسجيل دخول</a>
                                    </li>
                                @endif

                                @if (Route::has('register'))
                                    <li>
                                        <a href="{{ route('register') }}">مستخدم جديد</a>
                                    </li>
                                @endif
                            @endguest

                            @auth
    {{-- لو المستخدم داخل --}}
                                <li>
                                    <a href="#">
                                        {{ Auth::user()->name }}
                                    </a>
                                </li>

                                <li>
                                    <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                        تسجيل خروج
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            @endauth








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

	<!-- home page slider -->
	

<!-- end header -->

















@yield('content')




















<!-- footer -->

    <div class="footer-area ">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6 ">
					<div class="footer-box about-widget ">
						<h2 class="widget-title">  ماذا عنا   </h2>
						<p>  مرحبًا بكم في محل [ بيرد ]، وجهتكم الأولى لعالم الأناقة والراحة في عالم المفروشات
							 والستائر. نؤمن أن البيت ليس مجرد مكان للسكن،
							 بل لوحة فنية تُعبّر عن ذوقك وروحك. لذلك نقدم أرقى التصاميم
							 وأحدث الموديلات التي تجمع بين الفخامة والجودة والذوق الرفيع   </p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 ">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title ">  تواصل معنا   </h2>
						<ul>
							
							<p>  ١٥ شارع عجمى السيد مع الناصر متفرع من،
								 شارع حسن رضوان، محافظة الغربية طنطا</p>
							<li><a href="https://www.facebook.com/mohamed.mostafa.722962">faceboock</a></li>
							<li>support@fruitkha.com</li>
							<a href="tel:+201064308005">01064308005</a> 
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 ">
					<div class="footer-box pages ">
						<h2 class="widget-title"> الصفحات   </h2>

                            

						<ul>
							<li><a href="/section">  الأقسام  </a></li>
							<li><a href="/about">   عنا   </a></li>
							<li><a href="/product">المنتجات</a></li>
							<li><a href="/newproducts">	 	المنتجات الجديده </a></li>
							{{-- <li><a href="/topselling">الأكثر مبيعًا</a></li> --}}
								<li><a href="/productstable">   الادمن    </a></li>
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
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="text-center">
                      <p class="mb-0">© {{ date('Y') }} جميع الحقوق محفوظة | perde.com</p>
                </div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="https://www.facebook.com/mohamed.mostafa.722962" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							{{-- <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li> --}}
							<li><a href="https://www.instagram.com/mm4876475/" target="_blank"><i class="fab fa-instagram"></i></a></li>
							<a href="#" target="_blank">
                                 <img src="{{ asset('assets/img/tiktok.png') }}" alt="TikTok" style="width:25px; height:25px;">
                            </a>
							<li><a href="tel:01064308005" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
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
document.addEventListener('DOMContentLoaded', function() {
    // ✅ ربط العناصر بالـ ID الصحيح
    const form = document.getElementById('subscribeForm');
    const emailInput = document.getElementById('emailInput');
    const button = document.getElementById('subscribeButton');
    const message = document.getElementById('subscribeMessage');

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const email = emailInput.value.trim();
        if (!email) {
            showMessage('⚠️ من فضلك أدخل بريدك الإلكتروني', 'red');
            return;
        }

        const oldText = button.innerHTML;
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            // ✅ استدعاء المسار الخاص بحفظ الإيميل في قاعدة البيانات
            const response = await fetch('{{ route("subscribe.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({ email })
            });

            const data = await response.json();
            button.disabled = false;
            button.innerHTML = oldText;

            if (data.status === 'success') {
                showMessage(data.message, '#28a745');
                emailInput.value = '';
            } else {
                showMessage(data.message || '⚠️ هذا البريد موجود بالفعل أو حدث خطأ.', 'red');
            }

        } catch (error) {
            button.disabled = false;
            button.innerHTML = oldText;
            showMessage('❌ حدث خطأ في الاتصال', 'red');
        }
    });

    // ✅ دالة عرض الرسالة بتأثير Fade In / Fade Out
    function showMessage(text, color) {
        message.textContent = text;
        message.style.color = color;
        message.style.display = 'block';

        // تشغيل الأنيميشن
        setTimeout(() => message.classList.add('show'), 10);

        // بعد 3 ثواني تختفي بانيميشن ناعم
        setTimeout(() => {
            message.classList.remove('show');
            setTimeout(() => message.style.display = 'none', 500);
        }, 3000);
    }
});
</script>


</body>

</html>