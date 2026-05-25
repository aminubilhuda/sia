<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTemplateRaporRequest;
use App\Http\Requests\UpdateTemplateRaporRequest;
use App\Http\Traits\HasDataTable;
use App\Models\Kurikulum;
use App\Models\TemplateRapor;
use Illuminate\Http\Request;

class TemplateRaporController extends Controller
{
    use HasDataTable;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('admin.template-rapor.index');
    }

    public function api(Request $request)
    {
        return $this->dataTable(
            request: $request,
            query: TemplateRapor::with(['kurikulum'])->orderBy('id', 'desc'),
            columns: ['nama', 'kurikulum.nama', 'tipe', 'jenjang', 'is_active'],
            searchable: ['nama'],
        );
    }

    public function create()
    {
        $kurikulums = Kurikulum::all();

        return view('admin.template-rapor.create', compact('kurikulums'));
    }

    public function store(StoreTemplateRaporRequest $request)
    {
        $data = $request->validated();

        if (isset($data['konfigurasi']) && is_string($data['konfigurasi'])) {
            $data['konfigurasi'] = json_decode($data['konfigurasi'], true);
        }

        $data['template_path'] ??= '';

        TemplateRapor::create($data);

        session()->flash('success', 'Template rapor berhasil ditambahkan.');

        return redirect()->route('admin.template-rapor.index');
    }

    public function show(TemplateRapor $templateRapor)
    {
        $templateRapor->load('kurikulum');

        return view('admin.template-rapor.show', compact('templateRapor'));
    }

    public function edit(TemplateRapor $templateRapor)
    {
        $kurikulums = Kurikulum::all();

        return view('admin.template-rapor.edit', compact('templateRapor', 'kurikulums'));
    }

    public function update(UpdateTemplateRaporRequest $request, TemplateRapor $templateRapor)
    {
        $data = $request->validated();

        if (isset($data['konfigurasi']) && is_string($data['konfigurasi'])) {
            $data['konfigurasi'] = json_decode($data['konfigurasi'], true);
        }

        $data['template_path'] ??= '';

        $templateRapor->update($data);

        session()->flash('success', 'Template rapor berhasil diperbarui.');

        return redirect()->route('admin.template-rapor.index');
    }

    public function destroy(TemplateRapor $templateRapor)
    {
        $templateRapor->delete();

        session()->flash('success', 'Template rapor berhasil dihapus.');

        return redirect()->route('admin.template-rapor.index');
    }
}
