@extends('layouts.master')

@section('content')

<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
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
</div>
<!-- end breadcrumb section -->

<!-- products -->
<div class="product-section mt-150 mb-150">
    <div class="container">

        {{-- ✅ الفلاتر الخاصة بالأقسام --}}
        <div class="row">
            <div class="col-md-12">
                <div class="product-filters">
                    <ul>
                        @foreach ($sections as $item)
                            <li class="{{ request()->is('product/' . $item->id) ? 'active' : '' }}">
                                <a href="{{ url('/product/' . $item->id) }}">{{ $item->name }}</a>
                            </li>
                        @endforeach

                        <li class="{{ request()->is('product') ? 'active' : '' }}">
                            <a href="{{ url('/product') }}">الكل</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- ✅ عرض المنتجات --}}
        <div class="row product-lists">
            @foreach ($products as $item)
                <div class="col-lg-4 col-md-6 text-center">
                    <div class="single-product-item">

                        {{-- ✅ صورة المنتج الرئيسية فقط --}}
                        <div class="product-image text-center">
                            <a href="{{ url('/singleproduct/' . $item->id) }}">
                                @if($item->image)
                                    <img src="{{ asset('uploads/'. $item->image) }}"
                                         alt="{{ $item->name }}"
                                         style="width:250px; height:250px; object-fit:cover; border-radius:10px;">
                                @else
                                    <img src="{{ asset('uploads/default.png') }}"
                                         alt="No image"
                                         style="width:250px; height:250px; object-fit:cover; border-radius:10px;">
                                @endif
                            </a>
                        </div>

                        {{-- ✅ بيانات المنتج --}}
                        <h3>{{ $item->name }}</h3>
                        <p class="product-price"><span>السعر:</span> {{ $item->price }} جنيه </p>
                        <p class="product-price"><span>العدد:</span> {{ $item->count }}</p>

                        {{-- ✅ زر الإضافة للسلة --}}
                        <a href="#"
                           class="cart-btn add-to-cart"
                           data-id="{{ $item->id }}">
                           <i class="fas fa-shopping-cart"></i> 
                           إضافة إلى السلة
                        </a>

                        {{-- ✅ أزرار التحكم --}}
                        {{-- <p class="mt-3">
                            <a href="/editproduct/{{ $item->id }}" class="btn btn-primary">
                                <i class="fas fa-pen"></i> تعديل المنتج
                            </a>

                            <a href="/removeproduct/{{ $item->id }}" class="btn btn-danger">
                                <i class="fas fa-trash"></i> حذف المنتج
                            </a>
                        </p> --}}
                    </div>
                </div>
            @endforeach

            {{-- ✅ روابط الصفحات --}}
            <div style="text-align: center; margin:0px auto;">
                {{ $products->links() }}
            </div>
        </div>

    </div>
</div>
<!-- end products -->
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
.active a {
    color: #ebe4df;
    font-weight: bold;
}
svg {
    height: 50px !important;
}
</style>

{{-- ✅ كود إضافة المنتج للسلة --}}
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