<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProgramRequest;
use App\Models\Program;
use App\Models\Uid;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        return view('programs.index', [
            'programs' => Program::query()
                ->with(['unit:id,kode_unit,nama_unit', 'unitInduk:id,nama_unit_induk', 'prkDenganNilai'])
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
        return $this->form($program->load('prkDenganNilai'));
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
            'uids' => Uid::query()->orderBy('nama_unit_induk')->get(['id', 'kode_unit_induk', 'nama_unit_induk']),
            'units' => Unit::query()
                ->orderBy('nama_unit')
                ->orderBy('id')
                ->get(['id', 'id_unit_induk', 'kode_unit', 'nama_unit']),
        ]);
    }
}
