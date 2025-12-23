@extends('layouts.app')

@section('title', 'Kelola Blog')
@section('desc', 'Di halaman ini anda bisa kelola blog.')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>List Blog</h4>
        <div class="card-header-action">
            <a href="{{ route('blog.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i>
                Tambah
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped w-100" id="datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        var datatable = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ordering: true,
            ajax: {
                url: "{!! url()->current() !!}"
            },
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'ALL']
            ],
            responsive: true,
            order: [
                [0, 'desc'],
            ],
            columns: [
                {data: 'id', name: 'id'},
                {data: 'image', name: 'image'},
                {data: 'title', name: 'title'},
                {data: 'content', name: 'content'},
                {data: null, orderable: false, searchable: false},
            ],
            columnDefs: [{
                "targets": 1,
                "render": function(data, type, row, meta) {
                    let img = `assets/img/news/img01.jpg`; // Default image or placeholder
                    if (data) {
                        img = `storage/${data}`;
                    }
                    return `<img alt="image" src="{{ asset('/') }}${img}" width="100">`;
                }
            }, {
                "targets": 3,
                "render": function(data, type, row, meta) {
                    // Strip HTML tags for table view
                    var tmp = document.createElement("DIV");
                    tmp.innerHTML = data;
                    var text = tmp.textContent || tmp.innerText || "";
                    return text.substring(0, 100) + (text.length > 100 ? '...' : '');
                }
            }, {
                "targets": -1,
                "render": function(data, type, row, meta) {
                    return `
                        <form action="{{ url('/blog') }}/${row.id}" method="POST" class="d-flex">
                            @method('DELETE')
                            @csrf
                            <a href="{{ url('/blog') }}/${row.id}/edit" class="btn btn-sm btn-warning mr-2">
                                Edit
                            </a>
                            <button type="submit" class="btn-delete btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    `;
                }
            }],
            rowId: function(a) {
                return a;
            },
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                $('td:eq(0)', row).html(index);
            },
        });
    });
</script>
@endpush
