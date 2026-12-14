<!doctype html>
<html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222} h2{text-align:center;margin:8px 0 20px}
table{width:100%;border-collapse:collapse} th{background:#315eb5;color:#fff} th,td{border:1px solid #777;padding:6px;text-align:left}
.meta{text-align:right;font-size:9px;margin-bottom:8px}
</style></head><body>
<h2>Laporan Data Modul Pembelajaran</h2>
<div class="meta">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
<table>
    <thead><tr><th>ID Modul</th><th>Judul Modul</th><th>Mata Kuliah</th><th>Jenjang</th><th>Tahun Terbit</th></tr></thead>
    <tbody>
    @forelse($moduls as $modul)
        <tr><td>{{ $modul->id_modul }}</td><td>{{ $modul->judul_modul }}</td><td>{{ $modul->mata_kuliah }}</td><td>{{ $modul->jenjang }}</td><td>{{ $modul->tahun_terbit }}</td></tr>
    @empty
        <tr><td colspan="5" style="text-align:center">Tidak ada data</td></tr>
    @endforelse
    </tbody>
</table>
</body></html>
