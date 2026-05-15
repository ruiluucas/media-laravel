<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTurmaRequest;
use App\Models\Turma;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TurmaController extends Controller
{
    public function create(): View
    {
        return view('turmas.create', [
            'turmas' => Turma::query()
                ->withCount('alunos')
                ->latest()
                ->get(),
        ]);
    }

    public function store(StoreTurmaRequest $request): RedirectResponse
    {
        Turma::create($request->validated());

        return redirect()
            ->route('turmas.create')
            ->with('status', 'Sala criada com sucesso.');
    }
}
