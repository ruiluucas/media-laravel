<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProvaRequest;
use App\Http\Requests\StoreRecuperacaoRequest;
use App\Models\Aluno;
use App\Models\Prova;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProvaController extends Controller
{
    public function create(): View
    {
        return view('provas.create', [
            'alunos' => Aluno::query()
                ->with('turma')
                ->orderBy('nome')
                ->get(),
            'provas' => Prova::query()
                ->with('aluno.turma')
                ->latest('data')
                ->latest()
                ->get(),
            'provasRecuperacao' => Prova::query()
                ->with('aluno.turma')
                ->latest('data')
                ->latest()
                ->get()
                ->filter
                ->precisaRecuperacao(),
        ]);
    }

    public function store(StoreProvaRequest $request): RedirectResponse
    {
        Prova::create($request->validated());

        return redirect()
            ->route('provas.create')
            ->with('status', 'Nota cadastrada com sucesso.');
    }

    public function storeRecuperacao(StoreRecuperacaoRequest $request, Prova $prova): RedirectResponse
    {
        if (! $prova->precisaRecuperacao()) {
            return redirect()
                ->route('provas.create')
                ->withErrors(['nota_recuperacao' => 'A recuperação só pode ser lançada para conceitos C ou D.']);
        }

        $prova->update($request->validated());

        return redirect()
            ->route('provas.create')
            ->with('status', $prova->fresh()->aprovado_na_recuperacao
                ? 'Recuperação cadastrada. Aluno aprovado na recuperação.'
                : 'Recuperação cadastrada. A soma ainda ficou abaixo de 10.');
    }
}
