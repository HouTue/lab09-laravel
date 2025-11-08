@extends('layouts.article')

@section('content')
<h2>{{ $article->title }}</h2>
<div> bởi {{ $article->user?->name }}</div>

@if($article->image_path)
  <img src="{{ asset('storage/'.$article->image_path) }}" alt="" style="max-width:100%">
@endif

<div>{{ $article->body }}</div>

@can('update', $article)
  <a href="{{ route('articles.edit', $article) }}">Sửa</a>
@endcan

@can('delete', $article)
  <form action="{{ route('articles.destroy', $article) }}" method="post" style="display:inline">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Xóa bài viết này?')">Xóa</button>
  </form>
@endcan
@endsection
