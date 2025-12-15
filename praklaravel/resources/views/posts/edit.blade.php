@extends('layouts.app')

@section('content')
<div style="
    max-width:850px; 
    margin:30px auto; 
    background:#0a0f1f; 
    padding:25px; 
    border-radius:10px; 
    box-shadow:0 0 20px rgba(0,255,255,0.15); 
    border:1px solid rgba(0,255,255,0.2);
">

    <h1 style="
        font-size:26px; 
        font-weight:bold; 
        margin-bottom:20px; 
        color:#00eaff; 
        text-shadow:0 0 8px #00eaff;
    ">
        Edit Post: {{ $post->title }}
    </h1>

    @if ($errors->any())
        <div style="
            background:rgba(255,0,70,0.15); 
            color:#ff3c78; 
            padding:12px; 
            border-radius:6px; 
            margin-bottom:15px; 
            border:1px solid rgba(255,0,70,0.4);
            backdrop-filter: blur(4px);
        ">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li style="color:#ff5e8e;">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <div style="margin-bottom:15px;">
            <label for="title" 
                style="display:block; font-weight:bold; margin-bottom:6px; color:#00eaff;">
                Judul Post
            </label>

            <input type="text" id="title" name="title" 
                value="{{ old('title', $post->title) }}" required
                style="
                    width:100%; 
                    padding:10px; 
                    background:#0f172a; 
                    border:1px solid #00eaff; 
                    color:#e2e8f0; 
                    border-radius:6px;
                    box-shadow:0 0 8px rgba(0,255,255,0.2);
                ">
        </div>

        <div style="margin-bottom:15px;">
            <label for="content" 
                style="display:block; font-weight:bold; margin-bottom:6px; color:#00eaff;">
                Isi Konten
            </label>

            <textarea id="content" name="content" rows="8" required
                style="
                    width:100%; 
                    padding:10px; 
                    background:#0f172a; 
                    border:1px solid #00eaff; 
                    color:#e2e8f0; 
                    border-radius:6px;
                    box-shadow:0 0 8px rgba(0,255,255,0.2);
                ">{{ old('content', $post->content) }}</textarea>
        </div>

        <a href="{{ route('posts.index') }}" 
            style="
                padding:8px 14px; 
                background:#6c757d; 
                color:white; 
                border-radius:6px; 
                text-decoration:none; 
                display:inline-block; 
                margin-right:6px;
                transition:0.2s;
            "
            onmouseover="this.style.boxShadow='0 0 10px #bbb'"
            onmouseout="this.style.boxShadow='none'">
            Batal
        </a>

        <button type="submit" 
            style="
                padding:8px 14px; 
                background:#00eaff; 
                color:black; 
                font-weight:bold;
                border:none; 
                border-radius:6px; 
                cursor:pointer;
                box-shadow:0 0 12px #00eaff;
                transition:0.3s;
            "
            onmouseover="this.style.boxShadow='0 0 18px #00eaff'"
            onmouseout="this.style.boxShadow='0 0 12px #00eaff'">
            Perbarui Post
        </button>
    </form>
</div>
@endsection
