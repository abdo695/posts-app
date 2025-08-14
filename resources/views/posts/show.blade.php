@extends('layout')

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">{{ $post->title }}</h4>
    </div>
    <div class="card-body">
        <p>{{ $post->content }}</p>
        <p class="text-muted">📅 {{ $post->created_at->format('Y-m-d') }}</p>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
</div>
@endsection
