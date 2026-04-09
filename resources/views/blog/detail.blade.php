@extends('layout.app')

@section('content')
    <div class="detail-container">
        <h2 class="content-title">{{ $blog->title }}</h2>

        <a href="/blog" class="btn-back">
            <span class="icon">&larr;</span> Kembali ke Blog
        </a>

        <div class="form-card">
            <div class="card-content">
                <div class="author-label">PENULIS : {{ $blog->author }}</div>
                <div class="blog-description">
                    {{ $blog->description }}
                </div>
            </div>

            <div class="button-group">
                <a href="/blog/edit/{{ $blog->id }}" class="btn-submit btn-update">Update</a>
                <button type="button" class="btn-submit btn-unpublish" data-bs-toggle="modal"
                    data-bs-target="#Unpublis_Artikel{{ $blog->id }}">
                    Unpublis Artikel
                </button>
            </div>
        </div>
    </div>

    {{-- Modal untuk hapus blog  --}}
    <div class="modal fade" id="Unpublis_Artikel{{ $blog->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('blog.destroy', $blog->id) }}" method="POST" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi !!!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah anda yakin ingin Unpublish {{ $blog->title }} Artikel ini dari halaman ??
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Lanjutkan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
