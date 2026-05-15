<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlunoRequest;
use App\Models\Aluno;
use App\Models\Turma;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlunoController extends Controller
{
    public function create(): View
    {
        return view('alunos.create', [
            'turmas' => Turma::query()
                ->orderBy('nome')
                ->get(),
            'alunos' => Aluno::query()
                ->with('turma')
                ->latest()
                ->get(),
        ]);
    }

    public function store(StoreAlunoRequest $request): RedirectResponse
    {
        Aluno::create($request->validated());

        return redirect()
            ->route('alunos.create')
            ->with('status', 'Aluno cadastrado com sucesso.');
    }
}
