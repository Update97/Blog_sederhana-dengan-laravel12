@extends('layout.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 class="content-title" style="margin: 0;">Artikel & Berita</h2>
        <a href="{{ route('blog.create') }}" class="btn-cv" style="font-size: 0.9rem; text-decoration: none;">
            + Tulis Artikel Baru
        </a>
    </div>
    @if (@session('success'))
        <div class="alert alert-info">{{ session('success') }}</div>
    @endif
    <div class="blog-container">
        <div class="blog-header">
        </div>
        <div class="blog-grid">
            @foreach ($blogs as $blog)
                <article class="card">
                    <div class="card-body">
                        <small style="color: var(--accent-orange); font-weight: 700;">{{ $blog->created_at }}</small>
                        <h3 class="card-title">{{ $blog->title }}</h3>
                        <p class="card-text">{{ $blog->description }}</p>
                        <a href="/blog/detail/{{ $blog->id }}"
                            style="text-decoration: none; color: var(--primary-dark); font-weight: 700;">Baca
                            Selengkapnya →</a>
                    </div>
                </article>
            @endforeach
        </div>
    </br>
        {{ $blogs->links() }}
    </div>
@endsection
