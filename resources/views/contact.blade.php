@extends('layouts.app')
@section('title', 'Contact')

@section('content')
<section class="max-w-2xl mx-auto px-6 py-24">
    <p class="text-violet-400 text-xs tracking-widest mb-2">CONTACT</p>
    <h1 class="text-3xl font-medium text-slate-100 mb-3">Hubungi saya</h1>
    <p class="text-slate-400 text-sm mb-10">
        Punya project menarik atau ingin berkolaborasi? Kirim pesan di bawah ini.
    </p>

    @if(session('success'))
    <div class="bg-teal-950 border border-teal-800 text-teal-400 text-sm px-5 py-4 rounded-xl mb-6">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('contact.send') }}" method="POST" class="flex flex-col gap-4">
        @csrf
        <div class="grid grid-cols-2 gap-4">
            <div>
                <input name="name" type="text" placeholder="Nama"
                    value="{{ old('name') }}"
                    class="w-full bg-[#13131a] border border-slate-800 rounded-lg px-4 py-3
                           text-slate-200 text-sm placeholder-slate-600
                           focus:outline-none focus:border-violet-600">
                @error('name')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <input name="email" type="email" placeholder="Email"
                    value="{{ old('email') }}"
                    class="w-full bg-[#13131a] border border-slate-800 rounded-lg px-4 py-3
                           text-slate-200 text-sm placeholder-slate-600
                           focus:outline-none focus:border-violet-600">
                @error('email')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
        <div>
            <input name="subject" type="text" placeholder="Subject"
                value="{{ old('subject') }}"
                class="w-full bg-[#13131a] border border-slate-800 rounded-lg px-4 py-3
                       text-slate-200 text-sm placeholder-slate-600
                       focus:outline-none focus:border-violet-600">
            @error('subject')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <textarea name="message" rows="5" placeholder="Pesan Anda..."
                class="w-full bg-[#13131a] border border-slate-800 rounded-lg px-4 py-3
                       text-slate-200 text-sm placeholder-slate-600 resize-none
                       focus:outline-none focus:border-violet-600">{{ old('message') }}</textarea>
            @error('message')
                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit"
            class="w-fit bg-violet-600 hover:bg-violet-700 text-white text-sm px-6 py-3
                   rounded-lg transition-colors">
            Kirim Pesan
        </button>
    </form>
</section>
@endsection