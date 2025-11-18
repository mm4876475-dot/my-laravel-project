
@extends('layouts.auth')

@section('content')



<style>
.social-icons {
  background-color: #0e0d0d; /* خلفية بيضاء */
  padding: 15px 25px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  display: inline-block;
}

.social-icons ul {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  justify-content: center; /* توسيط الأيقونات */
  align-items: center;
  gap: 20px;
}

.social-icons ul li {
  display: inline-block;
}

.social-icons a {
  color: #333;
  font-size: 20px;
  transition: 0.3s;
}

.social-icons a:hover {
  color: #ffcc00;
  transform: scale(1.2);
}

.social-icons img {
  width: 25px;
  height: 25px;
  transition: 0.3s;
}

.social-icons img:hover {
  transform: scale(1.3);
}




</style>







<div class="about-section mt-100 mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 offset-lg-1 text-center">
                <div class="section-title">
                    <h3>من <span class="orange-text">نحن</span></h3>
                </div>
                <p class="lead">
                    مرحبًا بكم في <strong>محل [ بيرد ]</strong>، وجهتكم الأولى لعالم الأناقة والراحة في عالم المفروشات والستائر.  
                    نؤمن أن البيت ليس مجرد مكان للسكن، بل لوحة فنية تُعبّر عن ذوقك وروحك.  
                    لذلك نقدم أرقى التصاميم وأحدث الموديلات التي تجمع بين <strong>الفخامة والجودة والذوق الرفيع</strong>.
                </p>
                <h4>
                    ستجد لدينا مجموعة مميزة من:
                    <br>🌟 الستائر الكلاسيكية والعصرية بجميع الأقمشة والألوان  
                    <br>🛏️ المفروشات وغرف النوم بتصاميم أنيقة  
                    <br>🛋️ الأنتريهات والصالونات الراقية  
                    <br>🪞 الإكسسوارات المنزلية التي تضيف لمسة جمال فريدة
                </h4>
                <h5>
                    نقدم منتجاتنا بخامات عالية الجودة وبأسعار تنافسية تناسب جميع الأذواق،  
                    مع <strong>خدمة تفصيل الستائر حسب الطلب</strong> لتناسب مساحة منزلك وتصميمه بدقة واحترافية.
                </h5>
                <p class="mt-4">
                    📍 العنوان: [  Perde، ١٥ شارع عجمى السيد مع الناصر متفرع من،
                     شارع حسن رضوان، محافظة الغربية 31515 ] <br>
                    📞 <a href="tel:+201064308005">01064308005</a> 
                </p>
            </div>
        </div>
    </div>
</div>


<div class="text-center my-5">
  <div class="social-icons">
    <ul>
      <li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
      <li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
      <li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
      <li>
        <a href="#" target="_blank">
          <img src="{{ asset('assets/img/tiktok.png') }}" alt="TikTok">
        </a>
      </li>
      <li><a href="#" target="_blank"><i class="fab fa-whatsapp"></i></a></li>
    </ul>
  </div>
</div>

@endsection