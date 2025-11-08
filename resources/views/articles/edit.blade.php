@extends('layouts.article')

@section('content')
<h2>Sửa bài viết</h2>

<form action="{{ route('articles.update', $article) }}" 
      method="post" enctype="multipart/form-data">
  @csrf
  @method('PUT')

  {{-- Tiêu đề --}}
  <div style="margin-bottom:10px;">
    <label>Tiêu đề</label><br>
    <input type="text" name="title" 
           value="{{ old('title', $article->title) }}" 
           style="width:100%; padding:6px;">
    @error('title')
      <div style="color:red;">{{ $message }}</div>
    @enderror
  </div>

  {{-- Nội dung --}}
  <div style="margin-bottom:10px;">
    <label>Nội dung</label><br>
    <textarea name="body" rows="6" style="width:100%; padding:6px;">{{ old('body', $article->body) }}</textarea>
    @error('body')
      <div style="color:red;">{{ $message }}</div>
    @enderror
  </div>

  {{-- Ảnh hiện tại (nếu có) --}}
  @if($article->image_path)
    <div style="margin-bottom:10px;">
      <label>Ảnh hiện tại:</label><br>
      <img src="{{ asset('storage/'.$article->image_path) }}" 
           alt="Ảnh minh hoạ" style="max-width:200px; border:1px solid #ddd;">
    </div>
  @endif

  {{-- Chọn ảnh mới --}}
  <div style="margin-bottom:10px;">
    <label>Chọn ảnh mới (nếu muốn thay đổi)</label><br>
    <input type="file" name="image" accept=".jpg,.jpeg,.png">
    @error('image')
      <div style="color:red;">{{ $message }}</div>
    @enderror
  </div>

  {{-- Tags --}}
  <div style="margin-bottom:10px;">
    <label>Tags (tuỳ chọn)</label><br>
    <input type="text" name="tags" 
           value="{{ old('tags', $article->tags) }}" 
           style="width:100%; padding:6px;">
  </div>

  <button type="submit" 
          style="padding:8px 16px; background-color:#2563eb; color:white; border:none; border-radius:4px;">
    Cập nhật
  </button>
</form>
@endsection
