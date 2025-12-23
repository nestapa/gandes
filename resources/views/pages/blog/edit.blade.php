@extends('layouts.app')

@section('title', 'Edit Blog')
@section('desc', 'Di halaman ini anda bisa mengedit blog.')

@section('content')
<form action="{{ route('blog.update', $item->id) }}" method="POST" enctype="multipart/form-data" id="blogForm">
    @method('PUT')
    @csrf

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Blog</h4>
                </div>
                <div class="card-body">
                    <!-- Title -->
                    <div class="form-group row">
                        <label for="title" class="col-sm-3 col-form-label">Title</label>
                        <div class="col-sm-9">
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $item->title) }}">
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Category and Excerpt -->
                    <div class="form-group row">
                        <label for="category" class="col-sm-3 col-form-label">Category</label>
                        <div class="col-sm-9">
                            <input type="text" name="category" id="category"
                                class="form-control @error('category') is-invalid @enderror"
                                value="{{ old('category', $item->category) }}" placeholder="e.g. Travel, Lifestyle">
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="excerpt" class="col-sm-3 col-form-label">Excerpt (Short Description)</label>
                        <div class="col-sm-9">
                            <textarea name="excerpt" id="excerpt" rows="3"
                                class="form-control @error('excerpt') is-invalid @enderror"
                                placeholder="Optional. Auto-generated if empty.">{{ old('excerpt', $item->excerpt) }}</textarea>
                            @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <!-- Content - Quill Editor -->
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label">Content <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div id="editor" style="height: 300px; overflow-y: auto;"></div>
                            <input type="hidden" name="content" id="content">
                            @error('content')
                            <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-danger d-none" id="contentError">Konten wajib diisi!</small>
                        </div>
                    </div>
                </div>

                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>

        <!-- Image -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Image</h4>
                </div>
                <div class="card-body">
                    @if($item->image)
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="Current image" class="img-thumbnail"
                            style="max-height: 200px;">
                        <small class="d-block text-muted mt-1">Image saat ini</small>
                    </div>
                    @endif

                    <input type="file" name="image" id="image"
                        class="custom-file-input @error('image') is-invalid @enderror">
                    <label class="custom-file-label" for="image">Ganti Image</label>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti.</small>

                    @error('image')
                    <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Inisialisasi Quill
    const quill = new Quill('#editor', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline', 'strike'],
                ['blockquote', 'code-block'],
                [{ 'header': 1 }, { 'header': 2 }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'script': 'sub'}, { 'script': 'super' }],
                [{ 'indent': '-1'}, { 'indent': '+1' }],
                [{ 'direction': 'rtl' }],
                [{ 'size': ['small', false, 'large', 'huge'] }],
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'font': [] }],
                [{ 'align': [] }],
                ['clean'],
                ['link', 'image']
            ]
        }
    });

    // Isi dengan data lama (old input atau dari DB)
    @if(old('content'))
        quill.root.innerHTML = `{!! addslashes(old('content')) !!}`;
    @else
        quill.root.innerHTML = `{!! addslashes($item->content) !!}`;
    @endif

    // Validasi + sync sebelum submit
    document.getElementById('blogForm').addEventListener('submit', function(e) {
        const content = quill.root.innerHTML.trim();
        const errorMsg = document.getElementById('contentError');

        // Cek apakah kosong atau hanya <p><br></p>
        if (!content || content === '<p><br></p>' || content.length < 10) {
            e.preventDefault();
            errorMsg.classList.remove('d-none');
            quill.root.scrollIntoView({ behavior: 'smooth' });
            return false;
        }

        errorMsg.classList.add('d-none');
        document.getElementById('content').value = content;
    });

    // Custom file input label change
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endpush
