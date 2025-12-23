@extends('layouts.app')

@section('title', 'Edit Testimoni')
@section('desc', 'Di halaman ini anda bisa mengedit testimoni.')

@section('content')
<form action="{{ route('testimonial.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data" id="testiForm">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Testimoni</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $testimonial->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="role" class="col-sm-3 col-form-label">Role / Jabatan</label>
                        <div class="col-sm-9">
                            <input type="text" name="role" id="role" class="form-control @error('role') is-invalid @enderror" value="{{ old('role', $testimonial->role) }}" required>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="rating" class="col-sm-3 col-form-label">Rating (1-5)</label>
                        <div class="col-sm-9">
                            <input type="number" name="rating" id="rating" class="form-control @error('rating') is-invalid @enderror" value="{{ old('rating', $testimonial->rating) }}" min="1" max="5" required>
                            @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Konten Testimoni <span class="text-danger">*</span></label>
                        <div id="editor-content" style="height: 150px; overflow-y: auto;"></div>
                        <input type="hidden" name="content" id="content">
                        @error('content')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('testimonial.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
             <div class="card">
                <div class="card-header">
                    <h4>Foto Profil</h4>
                </div>
                <div class="card-body">
                    <input type="file" name="image" id="image" class="custom-file-input @error('image') is-invalid @enderror">
                    <label class="custom-file-label" for="image">Pilih Image</label>
                    <small class="text-muted">Format: jpg, jpeg, png. Max: 2MB.</small>
                    @if($testimonial->image)
                        <div class="mt-2">
                            <img src="{{ Storage::url($testimonial->image) }}" class="img-fluid rounded" style="max-width: 150px">
                        </div>
                    @endif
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

    var quillContent = new Quill('#editor-content', {
        theme: 'snow',
        modules: { toolbar: toolbarOptions }
    });

    quillContent.root.innerHTML = `{!! addslashes(old('content', $testimonial->content)) !!}`;

    document.getElementById('testiForm').addEventListener('submit', function(e) {
        document.getElementById('content').value = quillContent.root.innerHTML;
    });

    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endpush
