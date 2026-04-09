@extends('layout.app')

@section('content')
    <div class="about-container">
        <h2 class="content-title">Update Artikel</h2>
        @if ($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="form-card">
            <form action="/blog" method="POST">
                @csrf
                <div class="form-group">
                    <label>Judul Artikel</label>
                    <input type="text" name="title" class="form-control" value="{{ $data->title }}" placeholder="Contoh: Belajar Laravel itu Seru"></input>
                    @error('title')
                        <div id="title" class="form-text text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    @error('category')
                        <div id="category" class="form-text text-danger">{{ $message }}</div>
                    @enderror
                    <select name="category" class="form-control">
                        <option value="Tutorial">Tutorial</option>
                        <option value="Tech">Technology</option>
                        <option value="Food">Food</option>
                        <option value="Sport">Sport</option>
                        <option value="Life">Lifestyle</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Isi Artikel</label>
                    @error('description')
                        <div id="description" class="form-text text-danger">{{ $message }}</div>
                    @enderror
                    <textarea name="description" class="form-control" rows="8" placeholder="Tuliskan pemikiranmu di sini...">{{ $data->description }}</textarea>
                </div>
                
                <div class="form-group">
                    <label>Author</label>
                    @error('author')
                        <div id="author" class="form-text text-danger">{{ $message }}</div>
                    @enderror
                    <input type="text" name="author" class="form-control" placeholder="Penulis Artikel"></input>
                </div>

                <button type="submit" class="btn-submit">Publikasikan Artikel</button>
                <a href="{{ route('blog.index') }}"
                    style="margin-left: 15px; color: var(--text-muted); text-decoration: none;">Batal</a>
            </form>
        </div>
    </div>
@endsection
