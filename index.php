<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Blog</title>

    <style> 
        * { box-sizing: border-box }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #eef2f7;
            color: #1f2937;
        }

        .header {
            background: #2D5C7F;
            color: white;
            padding: 22px 30px;
            box-shadow: 0 3px 8px #0002;
        }
        .header h1 { margin: 0; font-size: 26px; }

        .wrap { display: flex; min-height: calc(100vh - 76px); }

        .sidebar {
            width: 250px;
            background: #000000;
            color: white;
            padding: 24px 15px;
        }

        .menu {
            display: block;
            width: 100%;
            text-align: left;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: white;
            padding: 13px 15px;
            margin-bottom: 10px;
            cursor: pointer;
            font-size: 15px;
        }

        .menu:hover,
        .menu.active {
            background: #2D5C7F;
        }

        .content { flex: 1; padding: 24px; }

        .card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 8px 25px #0001;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .btn {
            border: 0;
            border-radius: 8px;
            padding: 9px 13px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary { background: #2D5C7F; color: white; }
        .btn-warning { background: #FF8F56; color: white; }
        .btn-danger  { background: #984A59; color: white; }
        .btn-secondary { background: #6b7280; color: white; }

        .btn:disabled { opacity: .6; cursor: not-allowed }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }

        th { background: #f8fafc; }

        .thumb {
            width: 70px;
            height: 55px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .foto {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .aksi { display: flex; gap: 8px; }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: #0008;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 10;
        }

        .modal.show { display: flex; }

        .modal-box {
            background: white;
            border-radius: 16px;
            max-width: 620px;
            width: 100%;
            padding: 22px;
            max-height: 92vh;
            overflow: auto;
        }

        .modal-box h2 { margin-top: 0; }

        .form-row { margin-bottom: 14px; }

        .form-row label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-row input,
        .form-row textarea,
        .form-row select {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-row textarea {
            min-height: 110px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 18px;
        }

        .alert {
            padding: 11px 13px;
            border-radius: 9px;
            margin-bottom: 15px;
            display: none;
        }

        .alert.show { display: block; }
        .alert.success { background: #dcfce7; color: #166534; }
        .alert.error   { background: #fee2e2; color: #991b1b; }

        .muted { color: #6b7280; font-size: 13px; }

        .truncate {
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        @media(max-width:800px){
        .wrap{flex-direction:column}
        .sidebar{width:100%;display:flex;gap:8px;overflow:auto}
        .menu{white-space:nowrap}
        .content{padding:14px}
        .topbar{align-items:flex-start;gap:10px;flex-direction:column}
        table{font-size:13px}
        .aksi{flex-direction:column}
            }
            .confirm-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        margin: 0 auto 15px;
        }

        .confirm-box {
            text-align: center;
            max-width: 420px;
        }

        .confirm-box h2 {
            margin: 8px 0;
        }

        .confirm-box p {
            color: #6b7280;
            margin-bottom: 22px;
        }

        .confirm-actions {
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .btn-confirm-cancel {
            background: #9ca3af;
            color: white;
        }

        .btn-confirm-delete {
            background: #ef4444;
            color: white;
        }
        .modal-box.small {
        max-width: 400px !important;
        padding: 20px;
}

        
</style>
</head>

<body>

<header class="header">
    <h1>Sistem Manajemen Blog </h1>
</header>

<div class="wrap">
    <aside class="sidebar">
        <button class="menu active" data-page="penulis">Kelola Penulis</button>
        <button class="menu" data-page="artikel">Kelola Artikel</button>
        <button class="menu" data-page="kategori">Kelola Kategori</button>
    </aside>

    <main class="content">
        <div class="card">
            <div id="alert" class="alert"></div>
            <div id="app"></div>
        </div>
    </main>
</div>

<div id="modal" class="modal">
    <div class="modal-box">
        <h2 id="modalTitle"></h2>
        <form id="modalForm"></form>
    </div>
</div>

<script>
let currentPage = 'penulis';

const app = document.getElementById('app');
const alertBox = document.getElementById('alert');
const modal = document.getElementById('modal');
const modalTitle = document.getElementById('modalTitle');
const modalForm = document.getElementById('modalForm');

const esc = v => String(v ?? '').replace(/[&<>'"]/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    "'": '&#039;',
    '"': '&quot;'
}[c]));

function notify(msg, type = 'success') {
    alertBox.textContent = msg;
    alertBox.className = 'alert show ' + type;
    setTimeout(() => alertBox.className = 'alert', 3500);
}

function closeModal() {
    modal.classList.remove('show');
    modalForm.innerHTML = '';

    // ❗ kembalikan ke ukuran normal
    document.querySelector('.modal-box').classList.remove('small');
}

modal.addEventListener('click', e => {
    if (e.target === modal) closeModal();
});

document.querySelectorAll('.menu').forEach(btn => {
    btn.onclick = () => {
        document.querySelectorAll('.menu').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentPage = btn.dataset.page;
        loadPage();
    };
});

async function postForm(url, form) {
    const res = await fetch(url, {
        method: 'POST',
        body: new FormData(form)
    });

    const text = await res.text();

    try {
        return JSON.parse(text);
    } catch (e) {
        console.error('Response dari ' + url + ' bukan JSON:', text);
        return {
            status: 'error',
            message: 'Terjadi error pada file ' + url + '. Cek file PHP tersebut.'
        };
    }
}

async function getJSON(url) {
    const res = await fetch(url);
    const text = await res.text();

    try {
        return JSON.parse(text);
    } catch (e) {
        console.error('Response dari ' + url + ' bukan JSON:', text);
        notify('Terjadi error saat mengambil data dari ' + url, 'error');
        return [];
    }
}

function loadPage() {
    if (currentPage === 'penulis') loadPenulis();
    if (currentPage === 'artikel') loadArtikel();
    if (currentPage === 'kategori') loadKategori();
}

async function loadPenulis() {
    const data = await getJSON('ambil_penulis.php');

    app.innerHTML = `
        <div class="topbar">
            <h2>Data Penulis</h2>
            <button class="btn btn-primary" onclick="formPenulis()">+ Tambah Penulis</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                ${data.map(p => `
                    <tr>
                        <td><img class="foto" src="uploads_penulis/${esc(p.foto || 'default.png')}" alt="foto"></td>
                        <td>${esc(p.nama_depan)} ${esc(p.nama_belakang)}</td>
                        <td>${esc(p.user_name)}</td>
                        <td class="truncate">${esc(p.password)}</td>
                        <td>
                            <div class="aksi">
                                <button class="btn btn-warning" onclick="formPenulis(${p.id})">Edit</button>
                                <button class="btn btn-danger" onclick="hapusPenulis(${p.id})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="5" class="muted">Belum ada data penulis.</td></tr>'}
            </tbody>
        </table>
    `;
}

async function formPenulis(id = null) {
    const isEdit = id !== null;
    let p = {
        nama_depan: '',
        nama_belakang: '',
        user_name: '',
        foto: ''
    };

    if (isEdit) {
        const r = await getJSON('ambil_satu_penulis.php?id=' + id);
        if (r.status !== 'success') return notify(r.message, 'error');
        p = r.data;
    }

    modalTitle.textContent = isEdit ? 'Edit Penulis' : 'Tambah Penulis';

    modalForm.innerHTML = `
        <input type="hidden" name="id" value="${esc(p.id || '')}">

        <div class="form-row">
            <label>Nama Depan</label>
            <input name="nama_depan" required value="${esc(p.nama_depan)}">
        </div>

        <div class="form-row">
            <label>Nama Belakang</label>
            <input name="nama_belakang" required value="${esc(p.nama_belakang)}">
        </div>

        <div class="form-row">
            <label>Username</label>
            <input name="user_name" required value="${esc(p.user_name)}">
        </div>

        <div class="form-row">
            <label>Password ${isEdit ? '<span class="muted">(kosongkan jika tidak diganti)</span>' : ''}</label>
            <input name="password" type="password" ${isEdit ? '' : 'required'}>
        </div>

        <div class="form-row">
            <label>Foto Profil</label>
            <input name="foto" type="file" accept="image/*">
            <div class="muted">Maksimal 2 MB. Jika kosong saat tambah, digunakan default.png.</div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary">Simpan Data</button>
        </div>
    `;

    modalForm.onsubmit = async e => {
        e.preventDefault();

        const r = await postForm(
            isEdit ? 'update_penulis.php' : 'simpan_penulis.php',
            modalForm
        );

        notify(r.message, r.status === 'success' ? 'success' : 'error');

        if (r.status === 'success') {
            closeModal();
            loadPenulis();
        }
    };

    modal.classList.add('show');
}

async function hapusPenulis(id) {
    showDeleteConfirm('Data yang dihapus tidak dapat dikembalikan.', async () => {
        const fd = new FormData();
        fd.append('id', id);

        const res = await fetch('hapus_penulis.php', {
            method: 'POST',
            body: fd
        });

        const r = await res.json();
        notify(r.message, r.status === 'success' ? 'success' : 'error');
        loadPenulis();
    });
}
async function loadKategori() {
    const data = await getJSON('ambil_kategori.php');

    app.innerHTML = `
        <div class="topbar">
            <h2>Data Kategori Artikel</h2>
            <button class="btn btn-primary" onclick="formKategori()"> + Tambah Kategori</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                ${data.map(k => `
                    <tr>
                        <td>${esc(k.nama_kategori)}</td>
                        <td>${esc(k.keterangan)}</td>
                        <td>
                            <div class="aksi">
                                <button class="btn btn-warning" onclick="formKategori(${k.id})">Edit</button>
                                <button class="btn btn-danger" onclick="hapusKategori(${k.id})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="3" class="muted">Belum ada data kategori.</td></tr>'}
            </tbody>
        </table>
    `;
}

async function formKategori(id = null) {
    const isEdit = id !== null;
    let k = {
        nama_kategori: '',
        keterangan: ''
    };

    if (isEdit) {
        const r = await getJSON('ambil_satu_kategori.php?id=' + id);
        if (r.status !== 'success') return notify(r.message, 'error');
        k = r.data;
    }

    modalTitle.textContent = isEdit ? 'Edit Kategori' : 'Tambah Kategori';

    modalForm.innerHTML = `
        <input type="hidden" name="id" value="${esc(k.id || '')}">

        <div class="form-row">
            <label>Nama Kategori</label>
            <input name="nama_kategori" required value="${esc(k.nama_kategori)}">
        </div>

        <div class="form-row">
            <label>Keterangan</label>
            <textarea name="keterangan">${esc(k.keterangan)}</textarea>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary">Simpan Data</button>
        </div>
    `;

    modalForm.onsubmit = async e => {
        e.preventDefault();

        const r = await postForm(
            isEdit ? 'update_kategori.php' : 'simpan_kategori.php',
            modalForm
        );

        notify(r.message, r.status === 'success' ? 'success' : 'error');

        if (r.status === 'success') {
            closeModal();
            loadKategori();
        }
    };

    modal.classList.add('show');

    
}
function showDeleteConfirm(message, onConfirm) {
    modalTitle.textContent = '';

    document.querySelector('.modal-box').classList.add('small');

    modalForm.innerHTML = `
        <div class="confirm-box">
            <div class="confirm-icon">🗑</div>
            <h2>Hapus data ini?</h2>
            <p>${message}</p>

            <div class="confirm-actions">
                <button type="button" class="btn btn-confirm-cancel" onclick="closeModal()">Batal</button>
                <button type="button" class="btn btn-confirm-delete" id="btnDeleteConfirm">Ya, Hapus</button>
            </div>
        </div>
    `;

    modal.classList.add('show');

    document.getElementById('btnDeleteConfirm').onclick = async () => {
        await onConfirm();
        closeModal();
    };
}

async function hapusKategori(id) {
    showDeleteConfirm('Data yang dihapus tidak dapat dikembalikan.', async () => {
        const fd = new FormData();
        fd.append('id', id);

        const res = await fetch('hapus_kategori.php', {
            method: 'POST',
            body: fd
        });

        const r = await res.json();
        notify(r.message, r.status === 'success' ? 'success' : 'error');
        loadKategori();
    });
}

async function loadArtikel() {
    const data = await getJSON('ambil_artikel.php');

    app.innerHTML = `
        <div class="topbar">
            <h2>Data Artikel</h2>
            <button class="btn btn-primary" onclick="formArtikel()"> + Tambah Artikel</button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                ${data.map(a => `
                    <tr>
                        <td><img class="thumb" src="uploads_artikel/${esc(a.gambar)}" alt="gambar"></td>
                        <td>${esc(a.judul)}</td>
                        <td>${esc(a.nama_kategori)}</td>
                        <td>${esc(a.nama_depan)} ${esc(a.nama_belakang)}</td>
                        <td>${esc(a.hari_tanggal)}</td>
                        <td>
                            <div class="aksi">
                                <button class="btn btn-warning" onclick="formArtikel(${a.id})">Edit</button>
                                <button class="btn btn-danger" onclick="hapusArtikel(${a.id})">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `).join('') || '<tr><td colspan="6" class="muted">Belum ada data artikel.</td></tr>'}
            </tbody>
        </table>
    `;
}

async function formArtikel(id = null) {
    const isEdit = id !== null;
    let a = {
        id_penulis: '',
        id_kategori: '',
        judul: '',
        isi: ''
    };

    const penulis = await getJSON('ambil_penulis.php');
    const kategori = await getJSON('ambil_kategori.php');

    if (penulis.length === 0 || kategori.length === 0) {
        return notify('Tambahkan minimal satu penulis dan satu kategori terlebih dahulu.', 'error');
    }

    if (isEdit) {
        const r = await getJSON('ambil_satu_artikel.php?id=' + id);
        if (r.status !== 'success') return notify(r.message, 'error');
        a = r.data;
    }

    modalTitle.textContent = isEdit ? 'Edit Artikel' : 'Tambah Artikel';

    modalForm.innerHTML = `
        <input type="hidden" name="id" value="${esc(a.id || '')}">

        <div class="form-row">
            <label>Judul</label>
            <input name="judul" required value="${esc(a.judul)}">
        </div>

        <div class="form-row">
            <label>Isi Artikel</label>
            <textarea name="isi" required>${esc(a.isi)}</textarea>
        </div>

        <div class="form-row">
            <label>Penulis</label>
            <select name="id_penulis" required>
                ${penulis.map(p => `
                    <option value="${p.id}" ${String(a.id_penulis) === String(p.id) ? 'selected' : ''}>
                        ${esc(p.nama_depan)} ${esc(p.nama_belakang)}
                    </option>
                `).join('')}
            </select>
        </div>

        <div class="form-row">
            <label>Kategori</label>
            <select name="id_kategori" required>
                ${kategori.map(k => `
                    <option value="${k.id}" ${String(a.id_kategori) === String(k.id) ? 'selected' : ''}>
                        ${esc(k.nama_kategori)}
                    </option>
                `).join('')}
            </select>
        </div>

        <div class="form-row">
            <label>Gambar Artikel ${isEdit ? '<span class="muted">(kosongkan jika tidak diganti)</span>' : ''}</label>
            <input name="gambar" type="file" accept="image/*" ${isEdit ? '' : 'required'}>
            <div class="muted">Maksimal 2 MB. Upload gambar wajib saat tambah artikel.</div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
            <button class="btn btn-primary">Simpan</button>
        </div>
    `;

    modalForm.onsubmit = async e => {
        e.preventDefault();

        const r = await postForm(
            isEdit ? 'update_artikel.php' : 'simpan_artikel.php',
            modalForm
        );

        notify(r.message, r.status === 'success' ? 'success' : 'error');

        if (r.status === 'success') {
            closeModal();
            loadArtikel();
        }
    };

    modal.classList.add('show');
}

async function hapusArtikel(id) {
    showDeleteConfirm('File gambar juga akan dihapus dan tidak dapat dikembalikan.', async () => {
        const fd = new FormData();
        fd.append('id', id);

        const res = await fetch('hapus_artikel.php', {
            method: 'POST',
            body: fd
        });

        const r = await res.json();
        notify(r.message, r.status === 'success' ? 'success' : 'error');
        loadArtikel();
    });
}
loadPage();
</script>


</body>
</html>