@extends('layouts.admin')

@section('content')
<div class="container mt-5" style="margin-left:240px; width:calc(100% - 240px)">
    <h2>الأقسام</h2>

    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('admin.sections.create') }}" class="btn btn-primary mb-3">إضافة قسم جديد</a>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>الاسم</th>
                <th>الوصف</th>
                <th>الصورة</th>
                <th>تاريخ الإنشاء</th>
                <th>التحكم</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $section)
            <tr>
                <td>{{ $section->id }}</td>
                <td>{{ $section->name }}</td>
                <td>{{ $section->description }}</td>
                <td>
                    @if($section->image)
                        {{-- <img src="{{ asset('uploads/sections/'.$section->image) }}" alt="{{ $section->name }}" width="60"> --}}
                    
                    <img src="{{ asset('uploads/sections/' . $section->image) }}"
                                         alt="{{ $section->image }}"
                                         style="width:100px; height:100px; object-fit:cover; border-radius:10px;">
                    
                        @endif
                </td>
                <td>{{ $section->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('admin.sections.delete', $section->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
