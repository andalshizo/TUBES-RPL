@extends('layouts.admin')

@section('title', 'Tambah Parfum')
@section('page_title', 'Tambah Parfum')

@section('content')
<div class="card" style="max-width:480px; padding:28px;">
    <div style="font-size:20px; font-weight:600; margin-bottom:20px;">Tambah Parfum</div>
    <form method="POST" action="{{ route('admin.parfum.store') }}" enctype="multipart/form-data">
        @include('admin.parfum._form')
    </form>
</div>
@endsection
