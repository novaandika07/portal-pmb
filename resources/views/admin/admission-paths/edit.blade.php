@extends('layouts.admin')

@section('title', 'Ubah Jalur Seleksi — Admin Nova Institut Technology')

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <a href="{{ route('admin.admission-paths.index') }}" class="w-fit min-h-[40px] inline-flex items-center gap-gutter-xs font-label text-label-md text-dark-accent hover:underline">
            ← Kembali ke Daftar Jalur
        </a>
        <h1 class="font-display text-headline-lg-mobile lg:text-headline-md text-dark-on-surface">
            Ubah Jalur Seleksi
        </h1>
    </div>

    <section class="max-w-3xl rounded-lg bg-dark-surface border border-dark-outline p-gutter-lg sm:p-gutter-xl">
        <form method="POST" action="{{ route('admin.admission-paths.update', $admissionPath) }}" novalidate class="flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')
            @include('admin.admission-paths._form', ['admissionPath' => $admissionPath])
        </form>
    </section>
@endsection
