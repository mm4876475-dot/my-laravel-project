@extends('layouts.master')

@section('content')

<!-- breadcrumb-section -->
<div class="breadcrumb-section breadcrumb-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-lg-2 text-center">
                <div class="breadcrumb-text">
                    <p>Fresh and Organic</p>
                    <h1>المنتجات الجديدة</h1>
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

                        <li class="{{ request()->is('newproducts') ? 'active' : '' }}">
                            <a href="{{ url('/newproducts') }}">المنتجات الجديدة</a>
                        </li>

                        <li class="{{ request()->is('product') ? 'active' : '' }}">
                            <a href="{{ url('/product') }}">كل المنتجات</a>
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
                        {{-- ✅ صورة المنتج --}}
                        <div class="product-image text-center">
                            <a href="{{ url('/singleproduct/' . $item->id) }}">
                                @if($item->image)
                                    <img src="{{ asset('uploads/' . $item->image) }}"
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
                        <p class="product-price"><span>السعر:</span> {{ $item->price }} جنيه</p>
                        <p class="product-price"><span>العدد:</span> {{ $item->count }}</p>

                        {{-- ✅ زر الإضافة للسلة --}}
                        <a href="#"
                           class="cart-btn add-to-cart"
                           data-id="{{ $item->id }}">
                           <i class="fas fa-shopping-cart"></i> 
                           إضافة إلى السلة
                        </a>

                        {{-- ✅ أزرار التحكم --}}
                        <p class="mt-3">
                            <a href="/editproduct/{{ $item->id }}" class="btn btn-primary">
                                <i class="fas fa-pen"></i> تعديل المنتج
                            </a>

                            <a href="/removeproduct/{{ $item->id }}" class="btn btn-danger">
                                <i class="fas fa-trash"></i> حذف المنتج
                            </a>
                        </p>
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


