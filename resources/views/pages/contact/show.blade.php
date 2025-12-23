@extends('layouts.app')

@section('title', 'Detail Pesan')

@section('desc', 'Detail pesan dari ' . $contact->name)

@section('content')
    <div class="card">
        <div class="card-header">
            <h4>{{ $contact->subject }}</h4>
            <div class="card-header-action">
                <a href="{{ route('contact.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>Pengirim:</strong>
                    <p>{{ $contact->name }} ({{ $contact->email }})</p>
                </div>
                <div class="col-md-6 text-md-right">
                    <strong>Tanggal:</strong>
                    <p>{{ $contact->created_at->format('d F Y H:i') }}</p>
                </div>
            </div>
            <hr>
            <div class="message-content">
                <strong>Pesan:</strong>
                <p>{!! nl2br(e($contact->message)) !!}</p>
            </div>
        </div>
        <div class="card-footer bg-whitesmoke text-right">
            <a href="mailto:{{ $contact->email }}" class="btn btn-primary">Balas Email</a>
            <form action="{{ route('contact.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Hapus</button>
            </form>
        </div>
    </div>
@endsection
