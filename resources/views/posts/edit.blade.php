@extends('layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4 class="mb-0">✏ تعديل البوست</h4>
    </div>
    <div class="card-body">
        <form action="{{ route('posts.update', $post) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">عنوان البوست</label>
                <input type="text" name="title" value="{{ $post->title }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">المحتوى</label>
                <textarea name="content" rows="4" class="form-control" required>{{ $post->content }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning">تحديث</button>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">رجوع</a>
        </form>
    </div>
</div>
@endsection
