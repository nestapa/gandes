@extends('layouts.app')

@section('title', 'Edit Proyek')
@section('desc', 'Di halaman ini anda bisa mengedit proyek.')

@section('content')
<form action="{{ route('project.update', $project->id) }}" method="POST" enctype="multipart/form-data" id="projectForm">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Proyek</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="title" class="col-sm-3 col-form-label">Judul Proyek</label>
                        <div class="col-sm-9">
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="category" class="col-sm-3 col-form-label">Kategori</label>
                        <div class="col-sm-9">
                            <input type="text" name="category" id="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $project->category) }}" required>
                            @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="project_date" class="col-sm-3 col-form-label">Tanggal Proyek</label>
                        <div class="col-sm-9">
                            <input type="date" name="project_date" id="project_date" class="form-control @error('project_date') is-invalid @enderror" value="{{ old('project_date', $project->project_date->format('Y-m-d')) }}" required>
                             @error('project_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Tinjauan (Overview) <span class="text-danger">*</span></label>
                        <div id="editor-overview" style="height: 200px; overflow-y: auto;"></div>
                        <input type="hidden" name="overview" id="overview">
                         @error('overview')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Tantangan (Challenge)</label>
                        <div id="editor-challenge" style="height: 200px; overflow-y: auto;"></div>
                        <input type="hidden" name="challenge" id="challenge">
                        @error('challenge')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Solusi (Solution)</label>
                        <div id="editor-solution" style="height: 200px; overflow-y: auto;"></div>
                        <input type="hidden" name="solution" id="solution">
                        @error('solution')<div class="text-danger mt-1">{{ $message }}</div>@enderror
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
                    @if($project->image)
                    <div class="mb-3 text-center">
                        <img src="{{ Storage::url($project->image) }}" alt="Current image" class="img-thumbnail"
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

    var quillOverview = new Quill('#editor-overview', { theme: 'snow', modules: { toolbar: toolbarOptions } });
    var quillChallenge = new Quill('#editor-challenge', { theme: 'snow', modules: { toolbar: toolbarOptions } });
    var quillSolution = new Quill('#editor-solution', { theme: 'snow', modules: { toolbar: toolbarOptions } });

    // Populate data
    @if(old('overview'))
        quillOverview.root.innerHTML = `{!! addslashes(old('overview')) !!}`;
    @else
        quillOverview.root.innerHTML = `{!! addslashes($project->overview) !!}`;
    @endif

    @if(old('challenge'))
        quillChallenge.root.innerHTML = `{!! addslashes(old('challenge')) !!}`;
    @else
        quillChallenge.root.innerHTML = `{!! addslashes($project->challenge) !!}`;
    @endif

    @if(old('solution'))
        quillSolution.root.innerHTML = `{!! addslashes(old('solution')) !!}`;
    @else
        quillSolution.root.innerHTML = `{!! addslashes($project->solution) !!}`;
    @endif

    // Sync on submit
    document.getElementById('projectForm').addEventListener('submit', function(e) {
        document.getElementById('overview').value = quillOverview.root.innerHTML;
        document.getElementById('challenge').value = quillChallenge.root.innerHTML;
        document.getElementById('solution').value = quillSolution.root.innerHTML;
    });
    
    // Custom file input label change
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endpush
