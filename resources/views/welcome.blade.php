@extends('layouts.master')




@section('content')

     <style>

          .subtitle{
			letter-spacing: 0px !important;
		  }

	</style>
<!-- home page slider -->
	<div class="homepage-slider">
		<!-- single home slider -->



		<div class="single-homepage-slider homepage-bg-1">
			<div class="container">
				<div class="row">
					<div class="col-md-12 col-lg-7 offset-lg-1 offset-xl-0">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">  تسوق عبر فروعنا  </p>
								<h1>     عرض على الدفاتر   </h1>
								<div class="hero-btns">
									<a href="{{ route('register') }}" class="boxed-btn">سجل معنا </a>
									<a href="/about" class="bordered-btn">تواصل معنا</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- single home slider -->
		<div class="single-homepage-slider homepage-bg-2">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-center">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle"> تسوق عبر فروعنا  </p>
								<h1></h1>
								<div class="hero-btns">
									<a href="/about" class="/about">تواصل معنا </a>
									<a href="{{ route('register') }}" class="bordered-btn"> سجل معنا  </a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- single home slider -->
		<div class="single-homepage-slider homepage-bg-3">
			<div class="container">
				<div class="row">
					<div class="col-lg-10 offset-lg-1 text-right">
						<div class="hero-text">
							<div class="hero-text-tablecell">
								<p class="subtitle">تسوق عبر فروعنا</p>
								<h1>أحدث صيحات الموضه</h1>
								<div class="hero-btns">
									<a href="{{ route('register') }}" class="boxed-btn">سجل معنا </a>
									<a href="/about" class="bordered-btn">تواصل معنا</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end home page slider -->



<!-- product section -->
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text"> أقسام    </span>  المنتجات  </h3>

						<p>  أفضل جوده وأحسن سعر  </p>
					</div>
				</div>
			</div>

			<div class="row">
					   
                     @foreach ($sections as $item)

				        <div class="col-lg-4 col-md-6 text-center">
				        	<div class="single-product-item">
				        		<div class="product-image">
				        			<a href="/product/{{ $item->id }}">
										{{-- <img src="assets/img/products/{{ $item-> image }}" style="width:250px; height:250px;"></a> --}}
										<img src="{{ asset('uploads/sections/' . $item->image) }}" style="width:250px; height:250px;"></a>
				        		</div>
				        		<h3>{{ $item-> name }}</h3>
				        		
				        		
				        	</div>
				        </div>
						 
					 @endforeach

			
				
				
			</div>

			
		</div>
	</div>
	<!-- end product section -->

  

               {{-- من نحن --}}

<div class="about-section mt-100 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-title">
                    <h3>من <span class="orange-text">نحن</span></h3>
                </div>
                <h4>
                    مرحبًا بكم في <strong>محل [ بيرد ]</strong>، وجهتكم الأولى لعالم الأناقة والراحة في عالم المفروشات والستائر.  
                    نؤمن أن البيت ليس مجرد مكان للسكن، بل لوحة فنية تُعبّر عن ذوقك وروحك.  
                    لذلك نقدم أرقى التصاميم وأحدث الموديلات التي تجمع بين <strong>الفخامة والجودة والذوق الرفيع</strong>.
				</h4>
                {{-- <h5>
                    ستجد لدينا مجموعة مميزة من:
                    <br>🌟 الستائر الكلاسيكية والعصرية بجميع الأقمشة والألوان  
                    <br>🛏️ المفروشات وغرف النوم بتصاميم أنيقة  
                    <br>🛋️ الأنتريهات والصالونات الراقية  
                    <br>🪞 الإكسسوارات المنزلية التي تضيف لمسة جمال فريدة
				</h5>
                <p>
                    نقدم منتجاتنا بخامات عالية الجودة وبأسعار تنافسية تناسب جميع الأذواق،  
                    مع <strong>خدمة تفصيل الستائر حسب الطلب</strong> لتناسب مساحة منزلك وتصميمه بدقة واحترافية.
                </p>
                <p class="mt-4">
                    📍 العنوان: [اكتب العنوان هنا] <br>
                    📞 للتواصل: [رقم الهاتف]
                </p> --}}
            </div>
        </div>
    </div>
</div>






	{{-- فريقنا  --}}
    <div class="mt-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3>  فريقنا <span class="orange-text"></span></h3>
						{{-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p> --}}
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-1"></div>
						<h4>Jimmy Doe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="single-team-item">
						<div class="team-bg team-bg-2"></div>
						<h4>Marry Doe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0">
					<div class="single-team-item">
						<div class="team-bg team-bg-3"></div>
						<h4>Simon Joe <span>Farmer</span></h4>
						<ul class="social-link-team">
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>




{{-- اراء العملاء  --}}


<div class="testimonail-section mt-80 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3> آراء <span class="orange-text"> العملاء </span></h3>
				</div>
			</div>

			<div class="col-lg-10 offset-lg-1 text-center">
				<div class="testimonial-sliders">
					@foreach ($review as $item)
						<div class="single-testimonial-slider">
							<div class="client-avater">
									@if($item->image)
										<img src="{{ asset('uploads/reviews/' . $item->image) }}" alt="{{ $item->name }}">
									@else
										<img src="{{ asset('assets/img/avaters/avatar2.png') }}" alt="default avatar">
									@endif
							</div>

							<div class="client-meta">
								<h3>{{ $item->name }}</h3>
								<p class="testimonial-body">
									{{ $item->massage }}
								</p>
								<div class="last-icon">
									<i class="fas fa-quote-right"></i>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</div>
</div>



	
@endsection