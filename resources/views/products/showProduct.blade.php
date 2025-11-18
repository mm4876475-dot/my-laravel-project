@extends('layouts.master')

@section('content')

<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <h1>وصف المنتج</h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end breadcrumb section -->

<!-- single product -->
<div class="single-product mt-150 mb-150">
    <div class="container">
        <div class="row">

            {{-- ✅ الصور --}}
                    <div class="col-md-6 d-flex align-items-start" style="gap: 20px;">
                         <!-- الصور الصغيرة -->
                         <div class="d-flex flex-column justify-content-start">
                             @foreach($product->images as $image)
                                 <img src="{{ asset('uploads/' . $image->image) }}"
                                      class="img-thumbnail mb-2"
                                      style="width:80px; height:80px; object-fit:cover; cursor:pointer;"
                                      onclick="changeMainImage('{{ asset('uploads/' . $image->image) }}')">
                             @endforeach
                         </div>
                     
                         <!-- الصورة الكبيرة -->
                         <div class="flex-grow-1">
                             <img id="mainImage" 
                                  src="{{ asset('uploads/' . $product->image) }}" 
                                  class="img-fluid rounded border"
                                  style="width:350px; height:350px; object-fit:cover;">
                         </div>
                    </div>

            {{-- ✅ كود تبديل الصورة --}}
            <script>
            function changeMainImage(src) {
                document.getElementById('mainImage').src = src;
            }
            </script>

            {{-- ✅ تفاصيل المنتج --}}
            <div class="col-md-4">
                <div class="single-product-content">
                    <h3>{{ $product->name }}</h3>
                    <p class="single-product-pricing"><span>السعر:</span> {{ $product->price }} جنيه</p>
                    <p>{{ $product->description }}</p>

                    <div class="single-product-form">
                        <a href="#" 
                           class="cart-btn add-to-cart" 
                           data-id="{{ $product->id }}">
                           <i class="fas fa-shopping-cart"></i> 
                           إضافة إلى السلة
                        </a>
                        <p><strong>القسم:</strong> {{ $product->section->name ?? 'غير محدد' }}</p>
                    </div>

                    <h4>شارك المنتج:</h4>
                    <ul class="product-share">
                        <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                        <li><a href=""><i class="fab fa-twitter"></i></a></li>
                        <li><a href=""><i class="fab fa-google-plus-g"></i></a></li>
                        <li><a href=""><i class="fab fa-linkedin"></i></a></li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- end single product -->


<!-- ✅ منتجات مشابهة -->
@if($relatedProducts->count() > 0)
<div class="more-products mb-150">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="section-title">	
                    <h3><span class="orange-text">منتجات مشابهة</span></h3>
                    <p>منتجات من نفس القسم أو أقسام أخرى قريبة في السعر</p>
                </div>
            </div>
        </div>

        <div class="row">
            @foreach($relatedProducts as $related)
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">
                        <div class="product-image">
                            <a href="{{ url('/singleproduct/' . $related->id) }}">
                                <img src="{{ asset('uploads/' . ($related->image ?? 'default.png')) }}"
                                     alt="{{ $related->name }}"
                                     style="width:250px; height:250px; object-fit:cover; border-radius:10px;">
                            </a>
                        </div>
                        <h3>{{ $related->name }}</h3>
                        <p class="product-price">
                            <span>السعر:</span> {{ $related->price }} جنيه
                        </p>
                        <a href="{{ url('/singleproduct/' . $related->id) }}" class="cart-btn">
                            <i class="fas fa-eye"></i> عرض المنتج
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif
<!-- end more products -->

@endsection


{{-- ✅ التنسيقات --}}
<style>
.cart-btn.disabled {
    opacity: 0.6;
    pointer-events: none;
    transition: all 0.3s;
}
.cart-btn.success {
    background-color: #28a745 !important;
    color: white !important;
}
img.img-thumbnail:hover {
    border: 2px solid #f28123;
}
</style>

{{-- ✅ سكربت إضافة المنتج للسلة --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const productId = this.dataset.id;
            const token = '{{ csrf_token() }}';
            const button = this;

            button.classList.add('disabled');
            button.innerHTML = '⏳ جاري الإضافة...';

            fetch(`/addproducttocart/${productId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    button.innerHTML = '✅ تمّت الإضافة';
                    setTimeout(() => {
                        button.innerHTML = '<i class="fas fa-shopping-cart"></i> إضافة إلى السلة';
                        button.classList.remove('disabled');
                    }, 2000);
                } else {
                    alert(data.message);
                    button.classList.remove('disabled');
                    button.innerHTML = '<i class="fas fa-shopping-cart"></i> إضافة إلى السلة';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ أثناء الإضافة');
                button.classList.remove('disabled');
                button.innerHTML = '<i class="fas fa-shopping-cart"></i> إضافة إلى السلة';
            });
        });
    });
});
</script>