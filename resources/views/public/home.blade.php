@extends('layouts.public')

@section('title', 'Beranda — Nova Institut Technology')

@section('content')
    <x-section-hero />
    <x-section-rector />
    <x-section-vision-mission />
    <x-section-study-programs :programs="$studyPrograms" />
    <x-section-news-announcements />
    <x-section-facilities />
    <x-section-cta />
@endsection
