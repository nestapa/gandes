@extends('layouts.app')

@section('title', 'Edit Tim')
@section('desc', 'Di halaman ini anda bisa mengedit anggota tim.')

@section('content')
<form action="{{ route('team.update', $team->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Tim</h4>
                </div>
                <div class="card-body">
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $team->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="role" class="col-sm-3 col-form-label">Role / Jabatan</label>
                        <div class="col-sm-9">
                            <input type="text" name="role" id="role" class="form-control @error('role') is-invalid @enderror" value="{{ old('role', $team->role) }}" required>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="facebook" class="col-sm-3 col-form-label">Facebook URL</label>
                        <div class="col-sm-9">
                            <input type="text" name="facebook" id="facebook" class="form-control @error('facebook') is-invalid @enderror" value="{{ old('facebook', $team->facebook) }}" placeholder="#">
                            @error('facebook')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="twitter" class="col-sm-3 col-form-label">Twitter URL</label>
                        <div class="col-sm-9">
                            <input type="text" name="twitter" id="twitter" class="form-control @error('twitter') is-invalid @enderror" value="{{ old('twitter', $team->twitter) }}" placeholder="#">
                            @error('twitter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="linkedin" class="col-sm-3 col-form-label">LinkedIn URL</label>
                        <div class="col-sm-9">
                            <input type="text" name="linkedin" id="linkedin" class="form-control @error('linkedin') is-invalid @enderror" value="{{ old('linkedin', $team->linkedin) }}" placeholder="#">
                            @error('linkedin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                </div>
                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('team.index') }}" class="btn btn-secondary">Batal</a>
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
                    @if($team->image)
                        <div class="mt-2">
                            <img src="{{ Storage::url($team->image) }}" class="img-fluid rounded" style="max-width: 150px">
                        </div>
                    @endif
                    @error('image')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    $(".custom-file-input").on("change", function() {
        var fileName = $(this).val().split("\\").pop();
        $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
    });
</script>
@endpush
