<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProgramRequest;
use App\Models\Program;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('programs.index', [
            'programs' => Program::query()
                ->with(['unit:id,id_unit_induk,kode_unit,nama_unit', 'unit.unitInduk:id,nama_unit_induk'])
                ->orderBy('nama_program')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(SaveProgramRequest $request): RedirectResponse
    {
        Program::query()->create($request->validated());

        return redirect()->route('programs.index')->with('status', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program): View
    {
        return $this->form($program);
    }

    public function update(SaveProgramRequest $request, Program $program): RedirectResponse
    {
        $program->update($request->validated());

        return redirect()->route('programs.index')->with('status', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $program->delete();

        return redirect()->route('programs.index')->with('status', 'Program berhasil dihapus.');
    }

    private function form(?Program $program): View
    {
        return view('programs.form', [
            'program' => $program,
            'units' => Unit::query()
                ->orderBy('nama_unit')
                ->orderBy('id')
                ->get(['id', 'kode_unit', 'nama_unit']),
        ]);
    }
}
