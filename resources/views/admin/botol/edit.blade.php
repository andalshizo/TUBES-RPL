@extends('layouts.admin')

@section('title', 'Edit Botol')
@section('page_title', 'Edit Botol')

@section('content')
<div class="card" style="max-width:480px; padding:28px;">
    <div style="font-size:20px; font-weight:600; margin-bottom:20px;">Edit Botol</div>
    <form method="POST" action="{{ route('admin.botol.update', $botol) }}" enctype="multipart/form-data">
        @include('admin.botol._form')
    </form>
</div>
@endsection
