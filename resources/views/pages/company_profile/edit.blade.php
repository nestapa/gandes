@extends('layouts.app')



@section('title', 'Edit Tentang Kami')
@section('desc', 'Di halaman ini anda bisa mengedit konten tentang kami.')

@section('content')
    <form action="{{ route('company-profile.update', $item->id) }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')

                    {{-- Header Section --}}
                    <h2 class="section-title">Header Section</h2>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Konten Header</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Title</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="header_title"
                                                class="form-control @error('header_title') is-invalid @enderror"
                                                value="{{ old('header_title', $item->header_title) }}">
                                            @error('header_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Video URL</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="video_url"
                                                class="form-control @error('video_url') is-invalid @enderror"
                                                value="{{ old('video_url', $item->video_url) }}">
                                            @error('video_url')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Konten</label>
                                        <div id="header-editor" style="height: 200px;"></div>
                                        <textarea name="header_content" id="header_content" style="display:none;">{{ old('header_content', $item->header_content) }}</textarea>
                                        @error('header_content')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Header Image</h4>
                                </div>
                                <div class="card-body">
                                    @if ($item->header_image)
                                        <div class="mb-3 text-center">
                                            <img src="{{ Storage::url($item->header_image) }}" alt="Header Image" class="img-thumbnail" style="max-height: 200px">
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="header_image" class="custom-file-input" id="header_image">
                                        <label class="custom-file-label" for="header_image">Pilih File</label>
                                    </div>
                                    @error('header_image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Vision Section --}}
                    <h2 class="section-title">Vision Section</h2>
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Konten Visi</h4>
                                </div>
                                <div class="card-body">
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label">Vision Title</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="vision_title"
                                                class="form-control @error('vision_title') is-invalid @enderror"
                                                value="{{ old('vision_title', $item->vision_title) }}">
                                            @error('vision_title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Vision Content</label>
                                        <div id="vision-editor" style="height: 200px;"></div>
                                        <textarea name="vision_content" id="vision_content" style="display:none;">{{ old('vision_content', $item->vision_content) }}</textarea>
                                        @error('vision_content')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Vision Image</h4>
                                </div>
                                <div class="card-body">
                                    @if ($item->vision_image)
                                        <div class="mb-3 text-center">
                                            <img src="{{ Storage::url($item->vision_image) }}" alt="Vision Image" class="img-thumbnail" style="max-height: 200px">
                                        </div>
                                    @endif
                                    <div class="custom-file">
                                        <input type="file" name="vision_image" class="custom-file-input" id="vision_image">
                                        <label class="custom-file-label" for="vision_image">Pilih File</label>
                                    </div>
                                    @error('vision_image')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                     <h2 class="section-title">Counters</h2>
                     <div class="row">
                         <div class="col-12">
                             <div class="card">
                                 <div class="card-body">
                                     <div class="row">
                                         <div class="col-md-4">
                                             <div class="form-group">
                                                 <label>Project Completed</label>
                                                 <input type="text" name="count_project"
                                                     class="form-control @error('count_project') is-invalid @enderror"
                                                     value="{{ old('count_project', $item->count_project) }}">
                                             </div>
                                         </div>
                                         <div class="col-md-4">
                                             <div class="form-group">
                                                 <label>Expert Team</label>
                                                 <input type="text" name="count_team"
                                                     class="form-control @error('count_team') is-invalid @enderror"
                                                     value="{{ old('count_team', $item->count_team) }}">
                                             </div>
                                         </div>
                                         <div class="col-md-4">
                                             <div class="form-group">
                                                 <label>Positive Reviews</label>
                                                 <input type="text" name="count_review"
                                                     class="form-control @error('count_review') is-invalid @enderror"
                                                     value="{{ old('count_review', $item->count_review) }}">
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                     </div>

                     {{-- Contact Information Section --}}
                     <h2 class="section-title">Contact Information</h2>
                     <div class="row">
                         <div class="col-12">
                             <div class="card">
                                 <div class="card-body">
                                     <div class="row">
                                         <div class="col-md-6">
                                             <div class="form-group">
                                                 <label>Email</label>
                                                 <input type="email" name="email"
                                                     class="form-control @error('email') is-invalid @enderror"
                                                     value="{{ old('email', $item->email) }}">
                                                 @error('email')
                                                     <div class="invalid-feedback">{{ $message }}</div>
                                                 @enderror
                                             </div>
                                         </div>
                                         <div class="col-md-6">
                                             <div class="form-group">
                                                 <label>Phone</label>
                                                 <input type="text" name="phone"
                                                     class="form-control @error('phone') is-invalid @enderror"
                                                     value="{{ old('phone', $item->phone) }}">
                                                 @error('phone')
                                                     <div class="invalid-feedback">{{ $message }}</div>
                                                 @enderror
                                             </div>
                                         </div>
                                     </div>
                                     <div class="row">
                                         <div class="col-md-6">
                                             <div class="form-group">
                                                 <label>Address</label>
                                                 <textarea name="address" class="form-control @error('address') is-invalid @enderror" style="height: 100px">{{ old('address', $item->address) }}</textarea>
                                                 @error('address')
                                                     <div class="invalid-feedback">{{ $message }}</div>
                                                 @enderror
                                             </div>
                                         </div>
                                         <div class="col-md-6">
                                             <div class="form-group">
                                                 <label>Open Hours</label>
                                                 <textarea name="open_hours" class="form-control @error('open_hours') is-invalid @enderror" style="height: 100px">{{ old('open_hours', $item->open_hours) }}</textarea>
                                                 @error('open_hours')
                                                     <div class="invalid-feedback">{{ $message }}</div>
                                                 @enderror
                                             </div>
                                         </div>
                                     </div>
                                     <div class="form-group">
                                         <label>Footer Description (Contact Page)</label>
                                         <textarea name="footer_description" class="form-control @error('footer_description') is-invalid @enderror">{{ old('footer_description', $item->footer_description) }}</textarea>
                                         @error('footer_description')
                                             <div class="invalid-feedback">{{ $message }}</div>
                                         @enderror
                                     </div>
                                     <div class="row">
                                         <div class="col-12">
                                             <div class="form-group">
                                                 <label>Google Maps Embed Code (iFrame)</label>
                                                 <textarea name="map_embed_code" class="form-control @error('map_embed_code') is-invalid @enderror" style="height: 150px">{{ old('map_embed_code', $item->map_embed_code) }}</textarea>
                                                 @error('map_embed_code')
                                                     <div class="invalid-feedback">{{ $message }}</div>
                                                 @enderror
                                             </div>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="card-footer text-right">
                                     <button type="submit" class="btn btn-primary btn-lg">Simpan Perubahan</button>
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
            ['clean'],
            ['link', 'image']
        ];

        // Header Editor
        var headerQuill = new Quill('#header-editor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions }
        });
        headerQuill.root.innerHTML = `{!! addslashes(old('header_content', $item->header_content)) !!}`;

        // Vision Editor
        var visionQuill = new Quill('#vision-editor', {
            theme: 'snow',
            modules: { toolbar: toolbarOptions }
        });
        visionQuill.root.innerHTML = `{!! addslashes(old('vision_content', $item->vision_content)) !!}`;

        // Sync on submit
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            document.getElementById('header_content').value = headerQuill.root.innerHTML;
            document.getElementById('vision_content').value = visionQuill.root.innerHTML;
        });

        // Custom file input
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });
    </script>
@endpush
