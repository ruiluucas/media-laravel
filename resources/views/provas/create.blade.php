<x-layouts.app title="Cadastrar nota" heading="Cadastrar nota">
    <div class="grid gap-6 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <form method="POST" action="{{ route('provas.store') }}" class="grid gap-4">
                @csrf

                <div class="grid gap-2">
                    <label for="aluno_id" class="text-sm font-medium text-zinc-800">Aluno</label>
                    <select id="aluno_id" name="aluno_id" class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                        <option value="">Selecione um aluno</option>
                        @foreach ($alunos as $aluno)
                            <option value="{{ $aluno->id }}" @selected((string) old('aluno_id') === (string) $aluno->id)>{{ $aluno->nome }} - {{ $aluno->turma->nome }}</option>
                        @endforeach
                    </select>
                    @error('aluno_id')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label for="data" class="text-sm font-medium text-zinc-800">Data</label>
                    <input id="data" name="data" type="date" value="{{ old('data', now()->toDateString()) }}" class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    @error('data')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-2">
                    <label for="nota_adicional" class="text-sm font-medium text-zinc-800">Nota</label>
                    <input id="nota_adicional" name="nota_adicional" type="number" min="0" max="10" step="0.01" value="{{ old('nota_adicional') }}" class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                    @error('nota_adicional')
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex h-11 items-center justify-center rounded-md bg-teal-700 px-4 text-sm font-semibold text-white transition hover:bg-teal-800">
                    Cadastrar nota
                </button>
            </form>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-zinc-950">Recuperação</h2>

            <div class="mt-4 grid gap-4">
                @forelse ($provasRecuperacao as $provaRecuperacao)
                    <form method="POST" action="{{ route('provas.recuperacao.store', $provaRecuperacao) }}" class="grid gap-3 rounded-md border border-zinc-200 px-4 py-3">
                        @csrf
                        @method('PATCH')

                        <div class="grid gap-1">
                            <p class="font-medium text-zinc-900">{{ $provaRecuperacao->aluno->nome }}</p>
                            <p class="text-sm text-zinc-500">{{ $provaRecuperacao->aluno->turma->nome }} - média {{ number_format((float) $provaRecuperacao->nota_adicional, 2, ',', '.') }} - conceito {{ $provaRecuperacao->conceito }}</p>
                            <p class="text-sm text-zinc-600">{{ $provaRecuperacao->descricao }}</p>
                        </div>

                        @if ($provaRecuperacao->total_com_recuperacao !== null)
                            <p @class([
                                'rounded-md px-3 py-2 text-sm font-medium',
                                'bg-teal-50 text-teal-900' => $provaRecuperacao->aprovado_na_recuperacao,
                                'bg-red-50 text-red-900' => ! $provaRecuperacao->aprovado_na_recuperacao,
                            ])>
                                Soma atual: {{ number_format($provaRecuperacao->total_com_recuperacao, 2, ',', '.') }}.
                                {{ $provaRecuperacao->aprovado_na_recuperacao ? 'Aprovado na recuperação.' : 'Abaixo de 10.' }}
                            </p>
                        @endif

                        <div class="grid gap-2 sm:grid-cols-[1fr_auto] sm:items-end">
                            <div class="grid gap-2">
                                <label for="nota_recuperacao_{{ $provaRecuperacao->id }}" class="text-sm font-medium text-zinc-800">Nota da recuperação</label>
                                <input id="nota_recuperacao_{{ $provaRecuperacao->id }}" name="nota_recuperacao" type="number" min="0" max="10" step="0.01" value="{{ old('nota_recuperacao', $provaRecuperacao->nota_recuperacao) }}" class="h-11 rounded-md border border-zinc-300 px-3 text-sm outline-none transition focus:border-teal-600 focus:ring-2 focus:ring-teal-100">
                            </div>

                            <button type="submit" class="inline-flex h-11 items-center justify-center rounded-md bg-zinc-950 px-4 text-sm font-semibold text-white transition hover:bg-zinc-800">
                                Salvar recuperação
                            </button>
                        </div>

                        @error('nota_recuperacao')
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </form>
                @empty
                    <p class="rounded-md border border-dashed border-zinc-300 px-4 py-6 text-sm text-zinc-500">Nenhum aluno em recuperação.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-lg border border-zinc-200 bg-white p-5 shadow-sm">
            <h2 class="text-base font-semibold text-zinc-950">Notas cadastradas</h2>

            <div class="mt-4 grid gap-3">
                @forelse ($provas as $prova)
                    <div class="grid gap-2 rounded-md border border-zinc-200 px-4 py-3 sm:grid-cols-[1fr_auto] sm:items-center">
                        <div>
                            <p class="font-medium text-zinc-900">{{ $prova->aluno->nome }}</p>
                            <p class="mt-1 text-sm text-zinc-500">{{ $prova->aluno->turma->nome }} em {{ $prova->data->format('d/m/Y') }}</p>
                        </div>
                        <div class="text-right">
                            <span class="block text-lg font-semibold text-teal-700">{{ $prova->conceito }}</span>
                            <span class="text-xs text-zinc-500">{{ number_format((float) $prova->nota_adicional, 2, ',', '.') }}</span>
                            <span class="mt-1 block text-xs text-zinc-500">{{ $prova->descricao }}</span>
                        </div>
                    </div>
                @empty
                    <p class="rounded-md border border-dashed border-zinc-300 px-4 py-6 text-sm text-zinc-500">Nenhuma nota cadastrada.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.app>
