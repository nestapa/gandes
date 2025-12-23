@extends('layouts.app')

@section('title', 'Edit Layanan')
@section('desc', 'Di halaman ini anda bisa mengedit layanan.')

@section('content')
<form action="{{ route('service.update', $service->id) }}" method="POST" enctype="multipart/form-data" id="serviceForm">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Layanan</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="title" class="col-sm-3 col-form-label">Judul Layanan</label>
                        <div class="col-sm-9">
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $service->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Ringkasan (Excerpt) <span class="text-danger">*</span></label>
                        <div id="editor-excerpt" style="height: 150px; overflow-y: auto;"></div>
                        <input type="hidden" name="excerpt" id="excerpt">
                        @error('excerpt')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Konten (Content) <span class="text-danger">*</span></label>
                        <div id="editor-content" style="height: 300px; overflow-y: auto;"></div>
                        <input type="hidden" name="content" id="content">
                        @error('content')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
             <div class="card">
                <div class="card-header">
                    <h4>Image</h4>
                </div>
                <div class="card-body">
                    @if($service->image)
                    <div class="mb-3 text-center">
                        <img src="{{ Storage::url($service->image) }}" alt="Current image" class="img-thumbnail"
                            style="max-height: 200px;">
                        <small class="d-block text-muted mt-1">Image saat ini</small>
                    </div>
                    @endif
                    <input type="file" name="image" id="image" class="custom-file-input @error('image') is-invalid @enderror">
                    <label class="custom-file-label" for="image">Ganti Image</label>
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti.</small>
                    @error('image')<div class="text-danger mt-2">{{ $message }}</div>@enderror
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
    var toolbarOptions = [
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
    ];

    var quillExcerpt = new Quill('#editor-excerpt', { theme: 'snow', modules: { toolbar: toolbarOptions } });
    var quillContent = new Quill('#editor-content', { theme: 'snow', modules: { toolbar: toolbarOptions } });

    // Populate data
    @if(old('excerpt'))
        quillExcerpt.root.innerHTML = `{!! addslashes(old('excerpt')) !!}`;
    @else
        quillExcerpt.root.innerHTML = `{!! addslashes($service->excerpt) !!}`;
    @endif

    @if(old('content'))
        quillContent.root.innerHTML = `{!! addslashes(old('content')) !!}`;
    @else
        quillContent.root.innerHTML = `{!! addslashes($service->content) !!}`;
    @endif

    // Sync on submit
    document.getElementById('serviceForm').addEventListener('submit', function(e) {
        document.getElementById('excerpt').value = quillExcerpt.root.innerHTML;
        document.getElementById('content').value = quillContent.root.innerHTML;
    });
    
    // Custom file input label change
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endpush
