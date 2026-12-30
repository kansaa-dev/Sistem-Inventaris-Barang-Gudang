@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <h1>{{ $category->exists ? 'Edit' : 'Tambah' }} Kategori</h1>

    @foreach ($errors->all() as $error)
        <p><strong>{{ $error }}</strong></p>
    @endforeach

    <form method="POST" action="{{ $category->exists ? route('kategori.update', $category) : route('kategori.store') }}">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <p>Nama<br><input type="text" name="nama" value="{{ old('nama', $category->nama) }}"></p>
        <button type="submit">Simpan</button>
        <a href="{{ route('kategori.index') }}">Batal</a>
    </form>
@endsection
