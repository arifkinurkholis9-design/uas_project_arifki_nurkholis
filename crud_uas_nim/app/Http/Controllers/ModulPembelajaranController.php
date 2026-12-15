<?php

namespace App\Http\Controllers;

use App\Models\ModulPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ModulPembelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $moduls = ModulPembelajaran::latest('id_modul')->paginate(10);
        return view('admin.modul.index', compact('moduls'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.modul.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_modul' => ['required', 'string', 'max:150'],
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', 'in:D3,S1,S2,S3'],
            'tahun_terbit' => ['required', 'integer', 'between:1900,'.date('Y')],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
        ], [
            'gambar.required' => 'Gambar modul wajib dipilih.',
            'gambar.image' => 'Gambar harus berupa file gambar.',
            'file.required' => 'File modul wajib dipilih.',
        ]);

        $uploadDisk = config('filesystems.upload_disk', 'public');
        $validated['gambar'] = $request->file('gambar')->store('modul/gambar', $uploadDisk);
        $validated['file'] = $request->file('file')->store('modul/file', $uploadDisk);
        ModulPembelajaran::create($validated);

        return redirect()->route('admin.modul.index')->with('success', 'Data modul berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ModulPembelajaran $modulPembelajaran)
    {
        return view('admin.modul.show', compact('modulPembelajaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ModulPembelajaran $modulPembelajaran)
    {
        return view('admin.modul.edit', compact('modulPembelajaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ModulPembelajaran $modulPembelajaran)
    {
        $validated = $request->validate([
            'judul_modul' => ['required', 'string', 'max:150'],
            'mata_kuliah' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', 'in:D3,S1,S2,S3'],
            'tahun_terbit' => ['required', 'integer', 'between:1900,'.date('Y')],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:10240'],
        ]);

        $uploadDisk = config('filesystems.upload_disk', 'public');
        $oldFiles = [];

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('modul/gambar', $uploadDisk);
            $oldFiles[] = $modulPembelajaran->gambar;
        }

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('modul/file', $uploadDisk);
            $oldFiles[] = $modulPembelajaran->file;
        }

        $modulPembelajaran->update($validated);
        Storage::disk($uploadDisk)->delete(array_filter($oldFiles));

        return redirect()->route('admin.modul.index')->with('success', 'Data modul berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ModulPembelajaran $modulPembelajaran)
    {
        Storage::disk(config('filesystems.upload_disk', 'public'))
            ->delete([$modulPembelajaran->gambar, $modulPembelajaran->file]);
        $modulPembelajaran->delete();
        return redirect()->route('admin.modul.index')->with('success', 'Data modul berhasil dihapus.');
    }

    public function exportPdf()
    {
        $moduls = ModulPembelajaran::orderBy('id_modul')->get();
        $pdf = Pdf::loadView('admin.modul.pdf', compact('moduls'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('laporan-modul-pembelajaran.pdf');
    }
}
