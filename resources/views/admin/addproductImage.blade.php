@extends('layouts.auth')

@section('content')

<div class="container mt-5 mb-5" style="text-align: center">

    {{-- ✅ نموذج رفع صور متعددة --}}
    <form action="/StorProductImages" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row mt-5 mb-5">
            <input type="hidden" name="product_id" id="product_id" value="{{ $product->id }}">

            <div class="col-9">
                {{-- نضيف خاصية multiple ونغير الاسم إلى مصفوفة --}}
                <input type="file" class="form-control mb-3" name="photos[]" id="photos" multiple>
            </div>

            <div class="col-3 mb-2">
                <button type="submit" class="btn btn-primary px-5">حفظ</button>
            </div>

            <span class="text-danger">
                @error('photos')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
                @error('photos.*')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
            </span>
        </div>
    </form>

    {{-- ✅ عرض الصور الموجودة --}}
    <div class="row">
        @foreach ($productImages as $item)
            <div class="col-4">
                <img class="m-2" src="{{ asset('uploads/' . $item->image) }}" width="300" height="300">

                <a href="/removeproductphoto/{{ $item->id }}" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                    حذف الصورة
                </a>
            </div>
        @endforeach
    </div>
</div>

@endsection
