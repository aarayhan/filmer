@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold mb-4">Katalog Film</h2>
    <form method="GET" class="flex gap-4">
        <select name="genre" class="bg-slate-800 border-slate-700 rounded-lg px-4 py-2">
            <option value="">All Genres</option>
            @foreach($genres as $genre)
                <option value="{{ $genre['id'] }}" {{ $genreId == $genre['id'] ? 'selected' : '' }}>{{ $genre['name'] }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg">Filter</button>
    </form>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-600/20 border border-green-600 rounded-lg text-green-400">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($movies as $movie)
    <div class="group relative bg-slate-800 rounded-lg overflow-hidden hover:scale-105 transition-transform duration-300">
        @if(isset($movie['poster_path']) && $movie['poster_path'])
            <img src="https://image.tmdb.org/t/p/w500{{ $movie['poster_path'] }}" alt="{{ $movie['title'] }}" class="w-full aspect-[2/3] object-cover">
        @else
            <div class="w-full aspect-[2/3] bg-slate-700 flex items-center justify-center">
                <span class="text-slate-500">No Poster</span>
            </div>
        @endif
        
        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900 to-transparent"></div>
        
        <div class="absolute bottom-0 left-0 right-0 p-3">
            <h3 class="text-sm font-medium text-white line-clamp-2">{{ $movie['title'] }}</h3>
            <p class="text-xs text-slate-400">{{ isset($movie['release_date']) ? substr($movie['release_date'], 0, 4) : 'N/A' }}</p>
        </div>
        
        @if(in_array($movie['id'], $watchlist))
        <span class="absolute top-2 right-2 px-2 py-1 text-xs rounded bg-blue-600">Added</span>
        @endif
        
        @if(!in_array($movie['id'], $watchlist))
        <form method="POST" action="{{ route('watchlist.add') }}">
            @csrf
            <input type="hidden" name="id" value="{{ $movie['id'] }}">
            <input type="hidden" name="title" value="{{ $movie['title'] }}">
            <input type="hidden" name="overview" value="{{ $movie['overview'] ?? '' }}">
            <input type="hidden" name="release_date" value="{{ $movie['release_date'] ?? '' }}">
            <input type="hidden" name="poster_path" value="{{ $movie['poster_path'] ?? '' }}">
            <button type="submit" class="absolute bottom-12 right-2 bg-blue-600 hover:bg-blue-700 p-2 rounded-full opacity-0 group-hover:opacity-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </button>
        </form>
        @endif
    </div>
    @endforeach
</div>
@endsection