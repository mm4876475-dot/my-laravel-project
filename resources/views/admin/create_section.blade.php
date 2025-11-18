@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>إضافة قسم جديد</h2>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.sections.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>اسم القسم</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>الوصف</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>الصورة</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">حفظ</button>
        <a href="{{ route('admin.sections') }}" class="btn btn-secondary">رجوع</a>
    </form>
</div>
@endsection
