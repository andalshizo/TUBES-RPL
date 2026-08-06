@extends('layouts.admin')

@section('title', 'Tambah Botol')
@section('page_title', 'Tambah Botol')

@section('content')
<div class="card" style="max-width:480px; padding:28px;">
    <div style="font-size:20px; font-weight:600; margin-bottom:20px;">Tambah Botol</div>
    <form method="POST" action="{{ route('admin.botol.store') }}" enctype="multipart/form-data">
        @include('admin.botol._form')
    </form>
</div>
@endsection
