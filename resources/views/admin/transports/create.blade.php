@extends('layouts.admin')
@section('title', 'Tambah Armada — Admin AW Tour')
@section('page_title', 'Tambah Armada / Informasi Transportasi')
@section('content')
<div class="mx-auto max-w-4xl rounded-2xl border border-white/[0.06] bg-[#101726] p-6 sm:p-8 shadow-xl">
    <p class="mb-6 text-xs text-slate-400">Informasi yang disimpan di sini akan tampil pada katalog transportasi publik.</p>
    <form action="{{ route('admin.transports.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @include('admin.transports._form')
    </form>
</div>
@endsection
