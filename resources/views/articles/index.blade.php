@extends('layouts.article')

@section('content')
<h2>Danh sách bài viết</h2>

@auth
  <a href="{{ route('articles.create') }}">Viết bài mới</a>
@endauth

@foreach($articles as $a)
  <div style="border:1px solid #ddd; padding:10px; margin:10px 0;">
    <h3><a href="{{ route('articles.show', $a) }}">{{ $a->title }}</a></h3>
    <p>{{ Str::limit($a->body, 200) }}</p>
    <div>Tác giả: {{ $a->user?->name ?? 'N/A' }}</div>
  </div>
@endforeach

{{ $articles->links() }}
@endsection
