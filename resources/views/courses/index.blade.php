@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-7xl px-2 py-8">
    <div class="section-title-container mb-12">
        <span class="section-icon">
            <i class="fas fa-graduation-cap"></i>
        </span>
        <h2 class="section-title">جميع الدورات التعليمية</h2>
        <span class="section-underline"></span>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($courses as $course)
            @php
                $type = strtolower(trim($course->type_cours));
                $defaultImages = [
                    'برمجة' => 'images/laravel.png',
                    'html' => 'images/html.png',
                    'mysql' => 'images/MySQL.png',
                    'لغة إنجليزية' => 'images/flags/flag-us.png',
                    'لغة فرنسية' => 'images/flags/flag-fr.png',
                ];
                $image = $course->image ? asset('storage/'.$course->image) : asset($defaultImages[$type] ?? 'images/logo.jpg');
            @endphp
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-slate-200 hover:border-blue-400 transition-all duration-300">
                <img src="{{ $image }}" alt="{{ $course->titre }}" class="w-full h-44 object-cover rounded-t-2xl">
                <div class="p-4">
                    <h3 class="text-2xl font-bold text-slate-800 mb-3 text-center">{{ $course->titre }}</h3>
                    <p class="mb-2 text-slate-600 text-justify break-words overflow-auto max-h-32">{{ Str::limit($course->description, 120) }}</p>
                    <div class="flex flex-col gap-2 mt-2">
                        <span class="inline-block bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">نوع الدورة: {{ $course->type_cours }}</span>
                        <span class="inline-block bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">المستوى: {{ $course->niveau }}</span>
                    </div>
                    <a href="#" class="block mt-4 bg-gradient-to-r from-blue-500 to-cyan-400 text-white text-center py-2 rounded-xl font-bold shadow hover:from-blue-600 hover:to-cyan-500 transition">المزيد</a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="flex justify-center mt-10">
        {{ $courses->links() }}
    </div>
</div>
@endsection 