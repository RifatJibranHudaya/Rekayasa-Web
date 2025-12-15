@extends('layouts.app')

@section('content')
<div style="max-width:900px; margin:30px auto;">

    <h1 style="
        font-size:28px; 
        font-weight:bold; 
        margin-bottom:20px; 
        color:#00eaff; 
        text-shadow:0 0 10px #00eaff;
    ">
        Daftar Post
    </h1>

    @auth
        <a href="{{ route('posts.create') }}" 
           style="
                padding:8px 14px; 
                background:#00eaff; 
                color:black; 
                font-weight:bold;
                border-radius:6px; 
                text-decoration:none; 
                display:inline-block; 
                margin-bottom:15px;
                box-shadow:0 0 12px #00eaff;
                transition:0.3s;
           "
           onmouseover="this.style.boxShadow='0 0 18px #00eaff'"
           onmouseout="this.style.boxShadow='0 0 12px #00eaff'">
            + Buat Post Baru
        </a>
    @endauth

    @foreach ($posts as $post)
        <div style="
            background:#0a0f1f; 
            padding:18px; 
            border-radius:10px; 
            box-shadow:0 0 15px rgba(0,255,255,0.1);
            border:1px solid rgba(0,255,255,0.2);
            margin-bottom:18px;
        ">
            <h3 style="
                font-size:22px; 
                font-weight:bold; 
                margin-bottom:8px; 
                color:#00eaff; 
                text-shadow:0 0 6px #00eaff;
            ">
                {{ $post->title }}
            </h3>

            <p style="margin-bottom:10px; color:#cbd5e1; line-height:1.6;">
                {{ Str::limit($post->content, 150) }}
            </p>

            <small style="color:#94a3b8;">
                Ditulis oleh: 
                <span style="color:#38bdf8;">
                    {{ $post->user->name ?? 'Tidak diketahui' }}
                </span>
            </small>

            <div style="margin-top:12px;">

                {{-- Tombol Lihat --}}
                <a href="{{ route('posts.show', $post) }}" 
                   style="
                        padding:6px 12px; 
                        background:#00eaff; 
                        color:black; 
                        border-radius:6px; 
                        text-decoration:none; 
                        display:inline-block; 
                        margin-right:6px;
                        font-weight:bold;
                        box-shadow:0 0 10px #00eaff;
                        transition:0.3s;
                   "
                   onmouseover="this.style.boxShadow='0 0 16px #00eaff'"
                   onmouseout="this.style.boxShadow='0 0 10px #00eaff'">
                    Lihat
                </a>

                {{-- Tombol Edit (jika authorized) --}}
                @if(Auth::id() == $post->user_id || Auth::user()->is_admin)
                    <a href="{{ route('posts.edit', $post) }}" 
                       style="
                            padding:6px 12px; 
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
                                    padding:6px 12px; 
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
            </div>
        </div>
    @endforeach
</div>
@endsection
