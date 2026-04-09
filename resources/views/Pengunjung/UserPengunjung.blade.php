@extends('Layout.app')

@section('content')

<div class="p-5 mb-4 bg-light rounded-3 text-center">
    <h1 class="display-5 fw-bold">Belajar Programming Lebih Mudah</h1>
    <p class="fs-4">Tingkatkan skill coding kamu dengan panduan yang terstruktur.</p>
    <a href="#" class="btn btn-dark btn-lg">Gabung Sekarang</a>
</div>

<div class="container">
    <h2 class="mb-4">Materi Terbaru</h2>
    <div class="row">
        @foreach($blogs as $blog)
        <div class="col-md-6">
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">{{ $blog->title }}</h5>
                    <p class="card-text">{{ Str::limit($blog->content, 100) }}</p>
                    <a href="{{ route('blog.show', $blog->id) }}" class="btn btn-sm btn-outline-secondary">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection