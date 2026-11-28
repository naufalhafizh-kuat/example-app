@extends('admin.layout')

@section('title', 'Data Users')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<style>
    .watermark{position:fixed;bottom:15px;right:20px;z-index:9999;font-size:28px;font-weight:bold;line-height:1.1;text-align:center;color:#fff;-webkit-text-stroke:1px #000;text-shadow:2px 2px 4px #000;pointer-events:none}
</style>
<div class="watermark">Naufal_Hafizh<br>251011701151</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Data Users</h2>
    <button type="button" class="btn btn-primary" onclick="bukaTambah()">Tambah User</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <table id="tabelUser" class="table table-bordered align-middle w-100">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Role</th>
                    <th width="140">Action</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:10000; margin-top:75px">
    <div id="toastNotif" class="toast text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastPesan"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id">
                <div class="mb-2">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" id="name">
                    <div class="text-danger small" id="err-name"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" id="email">
                    <div class="text-danger small" id="err-email"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" autocomplete="new-password">
                    <div class="text-danger small" id="err-password"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Phone</label>
                    <input type="text" class="form-control" id="phone">
                    <div class="text-danger small" id="err-phone"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" id="address" rows="2"></textarea>
                    <div class="text-danger small" id="err-address"></div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Role</label>
                    <select class="form-select" id="role">
                        <option value="">Pilih Role</option>
                        <option value="admin">admin</option>
                        <option value="user">user</option>
                    </select>
                    <div class="text-danger small" id="err-role"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="btnSimpan" onclick="simpan()">Save changes</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
    const API = '/api/users';
    const H = {'Content-Type': 'application/json', 'Accept': 'application/json'};
    const FIELDS = ['name', 'email', 'password', 'phone', 'address', 'role'];

    const el = id => document.getElementById(id);
    const getModal = () => bootstrap.Modal.getOrCreateInstance(el('modalForm'));

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function notif(pesan, tipe = 'success') {
        const t = el('toastNotif');
        t.className = `toast text-bg-${tipe} border-0`;
        el('toastPesan').innerText = pesan;
        bootstrap.Toast.getOrCreateInstance(t, {delay: 3000}).show();
    }

    function bersihError() {
        FIELDS.forEach(f => el('err-' + f).innerText = '');
    }

    const tabel = new DataTable('#tabelUser', {
        ajax: {url: API, dataSrc: 'data', headers: {'Accept': 'application/json'}},
        columns: [
            {data: null, render: (d, t, r, meta) => meta.row + 1},
            {data: 'name', render: esc},
            {data: 'email', render: esc},
            {data: 'phone', defaultContent: '', render: esc},
            {data: 'address', defaultContent: '', render: esc},
            {data: 'role', defaultContent: '', render: esc},
            {data: null, orderable: false, searchable: false, render: u => `
                <button class="btn btn-sm btn-warning" onclick="bukaUbah(${u.id})">Edit</button>
                <button class="btn btn-sm btn-danger" onclick="hapus(${u.id})">Delete</button>
            `}
        ]
    });

    tabel.one('xhr', () => notif('Data user berhasil diambil'));

    function bukaTambah() {
        el('id').value = '';
        FIELDS.forEach(f => el(f).value = '');
        bersihError();
        el('judulModal').innerText = 'Tambah User';
        getModal().show();
    }

    async function bukaUbah(id) {
        const res = await (await fetch(`${API}/${id}`, {headers: H})).json();
        const u = res.data;
        el('id').value = u.id;
        FIELDS.forEach(f => el(f).value = f === 'password' ? '' : (u[f] ?? ''));
        bersihError();
        el('judulModal').innerText = 'Edit User';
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
            tabel.ajax.reload(null, false);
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
        if (!confirm('Yakin hapus user ini?')) return;
        const res = await fetch(`${API}/${id}`, {method: 'DELETE', headers: H});
        const json = await res.json();
        notif(json.message, res.ok ? 'success' : 'danger');
        tabel.ajax.reload(null, false);
    }
</script>
@endsection