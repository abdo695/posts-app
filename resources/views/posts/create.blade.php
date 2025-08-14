@extends('layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">➕ إضافة بوست جديد</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">عنوان البوست</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">المحتوى</label>
                <textarea name="content" rows="4" class="form-control" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">حفظ</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>
</div>
@endsection
