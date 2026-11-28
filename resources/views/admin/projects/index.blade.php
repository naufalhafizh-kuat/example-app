@extends('admin.layout')

@section('title', 'Data Project')

@section('content')
<style>
    .watermark{position:fixed;bottom:10px;right:15px;opacity:.6;font-weight:bold;z-index:9999}
</style>
<div class="watermark">NIM_KAMU - NAMA_KAMU</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold mb-0">Data Project</h3>
            <div>
                <a href="{{ route('admin.projects.pdf') }}" class="btn btn-danger fw-semibold me-2">Export PDF</a>
                <button type="button" class="btn btn-warning fw-semibold" onclick="bukaTambah()">+ Tambah Data</button>
            </div>
        </div>

        <div id="notif"></div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Teknologi</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabel">
                    <tr><td colspan="7" class="text-center text-muted">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal tambah / ubah -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id">
                <div class="mb-2">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" id="title">
                    <div class="text-danger small" id="err-title"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" id="description" rows="3"></textarea>
                    <div class="text-danger small" id="err-description"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Teknologi</label>
                    <input type="text" class="form-control" id="teknologi">
                    <div class="text-danger small" id="err-teknologi"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Image</label>
                    <input type="text" class="form-control" id="image">
                    <div class="text-danger small" id="err-image"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Status</label>
                    <input type="text" class="form-control" id="status">
                    <div class="text-danger small" id="err-status"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnSimpan" onclick="simpan()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
    const API = '/api/projects';
    const H = {'Content-Type': 'application/json', 'Accept': 'application/json'};
    const FIELDS = ['title', 'description', 'teknologi', 'image', 'status'];

    const el = id => document.getElementById(id);
    const getModal = () => bootstrap.Modal.getOrCreateInstance(el('modalForm'));

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function notif(pesan, tipe = 'success') {
        el('notif').innerHTML = `<div class="alert alert-${tipe}">${esc(pesan)}</div>`;
        setTimeout(() => el('notif').innerHTML = '', 3000);
    }

    function bersihError() {
        FIELDS.forEach(f => el('err-' + f).innerText = '');
    }

    async function muat() {
        const res = await (await fetch(API, {headers: H})).json();
        const data = res.data;
        if (!data.length) {
            el('tabel').innerHTML = '<tr><td colspan="7" class="text-center text-muted">Belum ada data project.</td></tr>';
            return;
        }
        el('tabel').innerHTML = data.map((p, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${esc(p.title)}</td>
                <td>${esc((p.description ?? '').length > 70 ? p.description.substring(0, 70) + '...' : p.description)}</td>
                <td>${esc(p.teknologi)}</td>
                <td>${esc(p.image)}</td>
                <td><span class="badge bg-secondary">${esc(p.status)}</span></td>
                <td>
                    <button class="btn btn-sm btn-primary" onclick="bukaUbah(${p.id})">Ubah</button>
                    <button class="btn btn-sm btn-danger" onclick="hapus(${p.id})">Hapus</button>
                </td>
            </tr>`).join('');
    }

    function bukaTambah() {
        el('id').value = '';
        FIELDS.forEach(f => el(f).value = '');
        bersihError();
        el('judulModal').innerText = 'Tambah Project';
        getModal().show();
    }

    async function bukaUbah(id) {
        const res = await (await fetch(`${API}/${id}`, {headers: H})).json();
        const p = res.data;
        el('id').value = p.id;
        FIELDS.forEach(f => el(f).value = p[f] ?? '');
        bersihError();
        el('judulModal').innerText = 'Ubah Project';
        getModal().show();
    }

    async function simpan() {
        const id = el('id').value;
        const body = {};
        FIELDS.forEach(f => body[f] = el(f).value);

        el('btnSimpan').disabled = true;
        const res = await fetch(id ? `${API}/${id}` : API, {
            method: id ? 'PUT' : 'POST',
            headers: H,
            body: JSON.stringify(body)
        });
        const json = await res.json();
        el('btnSimpan').disabled = false;

        if (res.ok) {
            getModal().hide();
            notif(json.message);
            muat();
        } else if (res.status === 422) {
            bersihError();
            Object.entries(json.errors).forEach(([f, msg]) => {
                if (el('err-' + f)) el('err-' + f).innerText = msg[0];
            });
        } else {
            notif(json.message ?? 'Terjadi kesalahan', 'danger');
        }
    }

    async function hapus(id) {
        if (!confirm('Yakin hapus data ini?')) return;
        const res = await fetch(`${API}/${id}`, {method: 'DELETE', headers: H});
        const json = await res.json();
        notif(json.message, res.ok ? 'success' : 'danger');
        muat();
    }

    muat();
</script>
@endsection