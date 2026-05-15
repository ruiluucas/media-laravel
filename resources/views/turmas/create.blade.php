<x-layouts.app title="Criar sala" heading="Criar sala">
    <div class="grid gap-6 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route('turmas.store') }}" class="grid gap-4">
                @csrf

                <div class="grid gap-2">
                    <label for="nome" class="text-sm font-medium text-zinc-800">Nome da sala</label>
                    <input id="nome" name="nome" type="text" value="{{ old('nome') }}" autofocus class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    @error('nome')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-md bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Criar sala
                </button>
            </form>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-zinc-950">Salas cadastradas</h2>

            <div class="mt-4 grid gap-3">
                @forelse ($turmas as $turma)
                    <div class="flex items-center justify-between gap-4 rounded-md border border-zinc-200 px-4 py-3">
                        <span class="font-medium text-zinc-900">{{ $turma->nome }}</span>
                        <span class="text-sm text-zinc-500">{{ $turma->alunos_count }} aluno(s)</span>
                    </div>
                @empty
                    <p class="rounded-md border border-dashed border-zinc-300 px-4 py-6 text-sm text-zinc-500">Nenhuma sala cadastrada.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
