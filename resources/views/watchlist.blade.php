@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h2 class="text-2xl font-bold mb-4">My Watchlist</h2>
    <div class="flex gap-4">
        <a href="{{ route('watchlist') }}" class="px-4 py-2 rounded-lg {{ !$status ? 'bg-slate-700' : 'bg-slate-800 hover:bg-slate-700' }}">All</a>
        <a href="{{ route('watchlist') }}?status=planning" class="px-4 py-2 rounded-lg {{ $status == 'planning' ? 'bg-slate-700' : 'bg-slate-800 hover:bg-slate-700' }}">Planning</a>
        <a href="{{ route('watchlist') }}?status=watching" class="px-4 py-2 rounded-lg {{ $status == 'watching' ? 'bg-blue-600' : 'bg-slate-800 hover:bg-slate-700' }}">Watching</a>
        <a href="{{ route('watchlist') }}?status=finished" class="px-4 py-2 rounded-lg {{ $status == 'finished' ? 'bg-green-600' : 'bg-slate-800 hover:bg-slate-700' }}">Finished</a>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-4 bg-green-600/20 border border-green-600 rounded-lg text-green-400">
    {{ session('success') }}
</div>
@endif

@if($watchlist->isEmpty())
<div class="text-center py-12">
    <p class="text-slate-400">Belum ada film di daftar tontonan.</p>
    <a href="{{ route('dashboard') }}" class="text-blue-400 hover:underline">Browse film</a>
</div>
@else
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
    @foreach($watchlist as $item)
    <div class="group relative bg-slate-800 rounded-lg overflow-hidden hover:scale-105 transition-transform duration-300">
        @if($item->poster_path)
            <img src="{{ $item->poster_path }}" alt="{{ $item->title }}" class="w-full aspect-[2/3] object-cover">
        @else
            <div class="w-full aspect-[2/3] bg-slate-700 flex items-center justify-center">
                <span class="text-slate-500">No Poster</span>
            </div>
        @endif
        
        <!-- Gradient -->
        <div class="absolute bottom-0 left-0 right-0 h-24 bg-gradient-to-t from-slate-900 to-transparent"></div>
        
        <!-- Title -->
        <div class="absolute bottom-0 left-0 right-0 p-3">
            <h3 class="text-sm font-medium text-white line-clamp-2">{{ $item->title }}</h3>
            <p class="text-xs text-slate-400">{{ $item->release_year }}</p>
        </div>
        
        <!-- Status Badge -->
        <span class="absolute top-2 right-2 px-2 py-1 text-xs rounded 
            @switch($item->pivot->status)
                @case('planning') bg-slate-500 @break
                @case('watching') bg-blue-600 @break
                @case('finished') bg-green-600 @break
            @endswitch">
            @switch($item->pivot->status)
                @case('planning') Planning @break
                @case('watching') Watching @break
                @case('finished') Done @break
            @endswitch
        </span>
        
        <!-- Actions -->
        <div class="absolute bottom-12 left-2 right-2 flex gap-2 opacity-0 group-hover:opacity-100 transition">
            <!-- Update Status -->
            <form method="POST" action="{{ route('watchlist.update', $item->id) }}" class="flex-1">
                @csrf
                @method('PUT')
                <select name="status" onchange="this.form.submit()" class="w-full bg-slate-700 text-xs px-2 py-1 rounded">
                    <option value="planning" {{ $item->pivot->status == 'planning' ? 'selected' : '' }}>Planning</option>
                    <option value="watching" {{ $item->pivot->status == 'watching' ? 'selected' : '' }}>Watching</option>
                    <option value="finished" {{ $item->pivot->status == 'finished' ? 'selected' : '' }}>Finished</option>
                </select>
            </form>
            
            <!-- Remove -->
            <form method="POST" action="{{ route('watchlist.remove', $item->id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 p-1 rounded" onclick="return confirm('Hapus dari daftar?')">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection