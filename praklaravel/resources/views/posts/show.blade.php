@extends('layouts.app')

@section('content')
<div style="
    max-width:800px; 
    margin:30px auto; 
    background:#0a0f1f; 
    padding:25px; 
    border-radius:10px; 
    box-shadow:0 0 20px rgba(0,255,255,0.12);
    border:1px solid rgba(0,255,255,0.25);
">

    <h1 style="
        font-size:26px; 
        font-weight:bold; 
        margin-bottom:15px; 
        color:#00eaff; 
        text-shadow:0 0 10px #00eaff;
    ">
        {{ $post->title }}
    </h1>

    <p style="margin-bottom:15px; color:#cbd5e1; line-height:1.7;">
        {{ $post->content }}
    </p>

    <p style="color:#94a3b8; margin-bottom:20px;">
        Ditulis oleh: 
        <span style="color:#38bdf8;">
            {{ $post->user->name ?? 'Tidak diketahui' }}
        </span>
    </p>

    {{-- Tombol Kembali --}}
    <a href="{{ route('posts.index') }}" 
       style="
            padding:8px 14px; 
            background:#6c757d; 
            color:white; 
            border-radius:6px; 
            text-decoration:none; 
            display:inline-block; 
            margin-right:6px;
            font-weight:bold;
            box-shadow:0 0 10px #6c757d;
            transition:0.3s;
       "
       onmouseover="this.style.boxShadow='0 0 16px #6c757d'"
       onmouseout="this.style.boxShadow='0 0 10px #6c757d'">
        Kembali
    </a>

    @auth
        @if(Auth::id() == $post->user_id || Auth::user()->is_admin)

            {{-- Tombol Edit --}}
            <a href="{{ route('posts.edit', $post) }}" 
               style="
                    padding:8px 14px; 
                    background:#ffb347; 
                    color:black; 
                    border-radius:6px; 
                    text-decoration:none; 
                    display:inline-block; 
                    margin-right:6px;
                    font-weight:bold;
                    box-shadow:0 0 10px #ffb347;
                    transition:0.3s;
               "
               onmouseover="this.style.boxShadow='0 0 16px #ffb347'"
               onmouseout="this.style.boxShadow='0 0 10px #ffb347'">
                Edit
            </a>

            {{-- Tombol Hapus --}}
            <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        style="
                            padding:8px 14px; 
                            background:#ff3347; 
                            color:white; 
                            border:none; 
                            border-radius:6px; 
                            cursor:pointer;
                            font-weight:bold;
                            box-shadow:0 0 10px #ff3347;
                            transition:0.3s;
                        "
                        onmouseover="this.style.boxShadow='0 0 16px #ff3347'"
                        onmouseout="this.style.boxShadow='0 0 10px #ff3347'">
                    Hapus
                </button>
            </form>
        @endif
    @endauth
</div>
@endsection
