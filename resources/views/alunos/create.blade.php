<x-layouts.app title="Cadastrar aluno" heading="Cadastrar aluno">
    <div class="grid gap-6 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route('alunos.store') }}" class="grid gap-4">
                @csrf

                <div class="grid gap-2">
                    <label for="nome" class="text-sm font-medium text-zinc-800">Nome do aluno</label>
                    <input id="nome" name="nome" type="text" value="{{ old('nome') }}" autofocus class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    @error('nome')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label for="turma_id" class="text-sm font-medium text-zinc-800">Sala</label>
                    <select id="turma_id" name="turma_id" class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                        <option value="">Selecione uma sala</option>
                        @foreach ($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected((string) old('turma_id') === (string) $turma->id)>{{ $turma->nome }}</option>
                        @endforeach
                    </select>
                    @error('turma_id')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-md bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Cadastrar aluno
                </button>
            </form>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-zinc-950">Alunos cadastrados</h2>

            <div class="mt-4 grid gap-3">
                @forelse ($alunos as $aluno)
                    <div class="rounded-md border border-zinc-200 px-4 py-3">
                        <p class="font-medium text-zinc-900">{{ $aluno->nome }}</p>
                        <p class="mt-1 text-sm text-zinc-500">{{ $aluno->turma->nome }}</p>
                    </div>
                @empty
                    <p class="rounded-md border border-dashed border-zinc-300 px-4 py-6 text-sm text-zinc-500">Nenhum aluno cadastrado.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
