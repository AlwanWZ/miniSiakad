@extends('layouts.admin')

@section('title', 'Edit Mata Kuliah')

@section('content')
    <div class="admin-topbar">
        <h1>Edit Mata Kuliah</h1>
    </div>

    <div style="background: white; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08); margin-bottom: 24px;">
        <form>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" class="form-control" placeholder="Contoh: Pemrograman Web" value="">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kode Mata Kuliah</label>
                    <input type="text" class="form-control" placeholder="Contoh: IF-101" value="">
                </div>
                <div class="col-md-4">
                    <label class="form-label">SKS</label>
                    <input type="number" class="form-control" placeholder="Contoh: 3" min="1" max="10" value="">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Semester</label>
                    <select class="form-select">
                        <option selected>Pilih Semester</option>
                        <option>Semester 1</option>
                        <option>Semester 2</option>
                        <option>Semester 3</option>
                        <option>Semester 4</option>
                        <option>Semester 5</option>
                        <option>Semester 6</option>
                        <option>Semester 7</option>
                        <option>Semester 8</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Prodi</label>
                    <select class="form-select">
                        <option selected>Pilih Prodi</option>
                        <option>Teknik Informatika</option>
                        <option>Sistem Informasi</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" rows="4" placeholder="Masukkan deskripsi mata kuliah..."></textarea>
                </div>
            </div>

            <div style="margin-top: 24px; display: flex; gap: 12px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui
                </button>
                <a href="{{ route('admin.mata-kuliah.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
@endsection
