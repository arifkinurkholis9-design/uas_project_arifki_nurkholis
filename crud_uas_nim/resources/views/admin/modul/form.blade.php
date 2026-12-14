<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul Modul <span class="text-danger">*</span></label>
        <input type="text" name="judul_modul" value="{{ old('judul_modul', $modulPembelajaran->judul_modul ?? '') }}" class="form-control" maxlength="150" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Jenjang <span class="text-danger">*</span></label>
        <select name="jenjang" class="form-select" required>
            <option value="">Pilih jenjang</option>
            @foreach(['D3','S1','S2','S3'] as $jenjang)
                <option value="{{ $jenjang }}" @selected(old('jenjang', $modulPembelajaran->jenjang ?? '') === $jenjang)>{{ $jenjang }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label">Mata Kuliah <span class="text-danger">*</span></label>
        <input type="text" name="mata_kuliah" value="{{ old('mata_kuliah', $modulPembelajaran->mata_kuliah ?? '') }}" class="form-control" maxlength="150" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
        <input type="number" name="tahun_terbit" value="{{ old('tahun_terbit', $modulPembelajaran->tahun_terbit ?? date('Y')) }}" class="form-control" min="1900" max="{{ date('Y') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Gambar Modul @if(!isset($modulPembelajaran))<span class="text-danger">*</span>@endif</label>
        <input type="file" name="gambar" class="form-control" accept="image/jpeg,image/png,image/webp" @if(!isset($modulPembelajaran)) required @endif>
        <small class="text-secondary">JPG, JPEG, PNG, atau WEBP; maksimal 2 MB.</small>
    </div>
    <div class="col-md-6">
        <label class="form-label">File Modul @if(!isset($modulPembelajaran))<span class="text-danger">*</span>@endif</label>
        <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.ppt,.pptx" @if(!isset($modulPembelajaran)) required @endif>
        <small class="text-secondary">PDF, DOC, DOCX, PPT, atau PPTX; maksimal 10 MB.</small>
    </div>
    @isset($modulPembelajaran)
    <div class="col-12">
        <div class="alert alert-light border mb-0">
            Gambar saat ini: {{ basename($modulPembelajaran->gambar) }}<br>
            File saat ini: {{ basename($modulPembelajaran->file) }}<br>
            <small class="text-secondary">Kosongkan unggahan bila tidak ingin mengganti file.</small>
        </div>
    </div>
    @endisset
</div>
