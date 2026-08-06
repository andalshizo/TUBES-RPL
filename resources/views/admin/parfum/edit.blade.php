@extends('layouts.admin')

@section('title', 'Edit Parfum')
@section('page_title', 'Edit Parfum')

@section('content')
<div class="card" style="max-width:480px; padding:28px;">
    <div style="font-size:20px; font-weight:600; margin-bottom:20px;">Edit Parfum</div>
    <form method="POST" action="{{ route('admin.parfum.update', $parfum) }}" enctype="multipart/form-data">
        @include('admin.parfum._form')
    </form>
</div>
@endsection
