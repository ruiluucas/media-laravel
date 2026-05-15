<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? config('app.name', 'Media') }}</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-6xl flex-col gap-8 px-4 py-6 sm:px-6 lg:px-8">
            <header class="flex flex-col gap-4 border-b border-zinc-200 pb-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-teal-700">Controle escolar</p>
                    <h1 class="mt-1 text-2xl font-semibold tracking-normal text-zinc-950">{{ $heading ?? 'Media' }}</h1>
                </div>

                <nav class="flex flex-wrap gap-2 text-sm font-medium">
                    <a href="{{ route('turmas.create') }}" @class([
                        'rounded-md px-3 py-2 transition',
                        'bg-zinc-950 text-white' => request()->routeIs('turmas.*'),
                        'bg-white text-zinc-700 ring-1 ring-zinc-200 hover:bg-zinc-100' => ! request()->routeIs('turmas.*'),
                    ])>Sala</a>
                    <a href="{{ route('alunos.create') }}" @class([
                        'rounded-md px-3 py-2 transition',
                        'bg-zinc-950 text-white' => request()->routeIs('alunos.*'),
                        'bg-white text-zinc-700 ring-1 ring-zinc-200 hover:bg-zinc-100' => ! request()->routeIs('alunos.*'),
                    ])>Aluno</a>
                    <a href="{{ route('provas.create') }}" @class([
                        'rounded-md px-3 py-2 transition',
                        'bg-zinc-950 text-white' => request()->routeIs('provas.*'),
                        'bg-white text-zinc-700 ring-1 ring-zinc-200 hover:bg-zinc-100' => ! request()->routeIs('provas.*'),
                    ])>Nota</a>
                </nav>
            </header>

            @if (session('status'))
                <div class="rounded-md border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900">
                    {{ session('status') }}
                </div>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
