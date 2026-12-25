@extends('layouts.admin')

@section('title', 'Ubah Data Peminat — Admin Nova Institut Technology')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.inquiries.index') }}" class="w-fit min-h-[40px] inline-flex items-center gap-gutter-xs font-label text-label-md text-dark-accent hover:underline">
            ← Kembali ke Data Peminat
        </a>
        <h1 class="font-display text-headline-lg-mobile lg:text-headline-md text-dark-on-surface">
            Ubah Data Peminat
        </h1>
    </div>

    <section class="max-w-3xl rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl">
        <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" novalidate class="flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')
            @include('admin.inquiries._form', ['inquiry' => $inquiry])
        </form>
    </section>
@endsection
