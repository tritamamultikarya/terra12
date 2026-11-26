import express from 'express';
import session from 'express-session';
import path from 'path';
import { fileURLToPath } from 'url';
import { store, formatWaSchedule, getOffsetDate } from './data/store.js';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const app = express();
const PORT = Number(process.env.PORT || 3000);

app.set('trust proxy', 1);
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

app.use(express.urlencoded({ extended: true }));
app.use(express.json());
app.use(express.static(path.join(__dirname, 'public')));

const sessionMiddleware = session({
  secret: process.env.SESSION_SECRET || 'terra-multikarya-dev-secret',
  resave: false,
  saveUninitialized: false,
  cookie: {
    httpOnly: true,
    maxAge: 1000 * 60 * 60 * 8,
  },
});

app.use((req, res, next) => {
  sessionMiddleware(req, res, () => {
    const isHttps = req.secure || req.headers['x-forwarded-proto'] === 'https';
    if (req.session && req.session.cookie) {
      req.session.cookie.secure = Boolean(isHttps);
      req.session.cookie.sameSite = isHttps ? 'none' : 'lax';
    }
    next();
  });
});

function requireAuth(req, res, next) {
  if (req.session && req.session.user) {
    res.locals.user = req.session.user;
    return next();
  }
  if (req.path.startsWith('/api/')) {
    return res.status(401).json({ success: false, message: 'Unauthorized' });
  }
  return res.redirect('/loginpage');
}

// Health check
app.get('/up', (_req, res) => res.json({ status: 'ok' }));
app.get('/health', (_req, res) => res.json({ status: 'ok' }));

// Auth routes
app.get('/', (req, res) => {
  if (req.session && req.session.user) {
    return res.redirect('/home');
  }
  return res.render('login', { error: req.session?.flashError || null });
});

app.get('/loginpage', (req, res) => {
  const error = req.session?.flashError || null;
  if (req.session) req.session.flashError = null;
  return res.render('login', { error });
});

app.post('/login', (req, res) => {
  const { username, password } = req.body;
  const user = store.users.find(
    (u) => (u.username === username || u.email === username) && u.password === password
  );

  if (!user) {
    req.session.flashError = 'Username atau Password Salah';
    return res.redirect('/loginpage');
  }

  if (!['Admin', 'Perusahaan', 'Gudang', 'Manager Operasional'].includes(user.role)) {
    req.session.flashError = 'Anda tidak bisa login di aplikasi web ini!';
    return res.redirect('/loginpage');
  }

  req.session.user = {
    id: user.id,
    idperusahaan: user.idperusahaan,
    name: user.name,
    username: user.username,
    email: user.email,
    role: user.role,
  };
  req.session.flashError = null;
  return res.redirect('/home');
});

app.get('/logout', (req, res) => {
  req.session.destroy(() => {
    res.redirect('/loginpage');
  });
});

// Web UI Pages
app.get('/home', requireAuth, (req, res) => {
  const daerahPersonils = store.personils.map((p) => {
    const daerah = store.daerahProjects.find((d) => d.id === p.iddaerahproject);
    return {
      ...p,
      nama_daerah: daerah ? daerah.nama_daerah : '-',
    };
  });

  const statusCounts = {};
  for (const p of store.projects) {
    statusCounts[p.status] = (statusCounts[p.status] || 0) + 1;
  }

  const paidInvoices = store.invoices.filter((inv) => {
    const proj = store.projects.find((p) => p.id === inv.idproject);
    return proj && proj.status === 'lunas';
  });

  const stats = {
    activeProjects: store.projects.filter((p) => p.status !== 'lunas').length,
    totalInvoicePaid: paidInvoices.reduce((acc, i) => acc + Number(i.total || 0), 0),
    paidInvoicesCount: paidInvoices.length,
    pendingTimesheets: store.timesheets.filter((t) => t.status !== 'disetujui').length,
    totalPersonil: store.personils.length,
    statusCounts,
  };

  res.render('home', {
    daerahPersonils,
    daerahProjects: store.daerahProjects,
    stats,
  });
});

app.get('/project', requireAuth, (_req, res) => {
  res.render('projects', { clients: store.clients });
});

app.get('/invoice', requireAuth, (_req, res) => {
  res.render('invoices', { projects: store.projects });
});

app.get('/invoice/:id/cetak', requireAuth, (req, res) => {
  const invoice = store.invoices.find((i) => i.id === Number(req.params.id));
  if (!invoice) return res.status(404).send('Invoice tidak ditemukan');

  const project = store.projects.find((p) => p.id === invoice.idproject) || {};
  const client = store.clients.find((c) => c.id === project.idclient) || {};
  const items = (invoice.items || []).map((it) => {
    const desc = store.deskripsiItems.find((d) => d.id === it.iddeskripsiitem);
    const sat = store.satuans.find((s) => s.id === it.idsatuan);
    return {
      ...it,
      deskripsi: desc ? desc.nama_item : 'Jasa Pekerjaan NDT',
      satuan: sat ? sat.nama : 'Lot',
    };
  });

  res.render('invoice_print', {
    invoice: { ...invoice, items },
    project,
    client,
    perusahaan: store.perusahaan,
  });
});

const renderPenjadwalan = (_req, res) => {
  res.render('penjadwalan', {
    clients: store.clients,
    daerahProjects: store.daerahProjects,
    personils: store.personils,
    pekerjaans: store.pekerjaans,
    hariIni: getOffsetDate(0),
    besok: getOffsetDate(1),
  });
};

app.get('/penjadwalan', requireAuth, renderPenjadwalan);
app.get('/penjadwalan-personil', requireAuth, renderPenjadwalan);

app.get('/timesheet', requireAuth, (_req, res) => {
  res.render('timesheet');
});

app.get('/daily-report', requireAuth, (_req, res) => {
  res.render('timesheet');
});

app.get('/personil', requireAuth, (_req, res) => {
  res.render('personil');
});

app.get('/pegawai', requireAuth, (_req, res) => {
  res.render('pegawai_absensi', {
    pegawais: store.pegawais,
    absensis: store.absensis,
  });
});

app.get('/absensi', requireAuth, (_req, res) => {
  res.render('pegawai_absensi', {
    pegawais: store.pegawais,
    absensis: store.absensis,
  });
});

app.get('/barang', requireAuth, (_req, res) => {
  res.render('barang');
});

app.get('/client', requireAuth, (_req, res) => {
  res.render('client');
});

// Public / Mobile API endpoints ported from ApiBerandaController & LoginController
app.get('/api/beranda/tanggal', (_req, res) => {
  const now = new Date();
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const tanggal = `${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()}`;
  res.json({
    hari: days[now.getDay()],
    tanggal,
  });
});

app.post('/api/login', (req, res) => {
  const { username, password } = req.body;
  const user = store.users.find(
    (u) => (u.email === username || u.username === username) && u.password === password
  );
  if (!user) {
    return res.status(401).json({
      success: false,
      message: 'Invalid Username or Password',
    });
  }
  if (user.role === 'Pegawai') {
    return res.json({
      success: true,
      token: { token: `demo-token-${user.id}` },
      data: { id: user.id, name: user.name, email: user.email, role: user.role },
    });
  }
  return res.json({
    success: false,
    message: 'Anda tidak bisa login di aplikasi ini!',
    data: { id: user.id, name: user.name, role: user.role },
  });
});

// Projects API
app.get('/api/projects', requireAuth, (req, res) => {
  let list = store.projects.map((p) => {
    const client = store.clients.find((c) => c.id === Number(p.idclient));
    return { ...p, client_nama: client ? client.nama_perusahaan : '-' };
  });
  if (req.query.status) {
    list = list.filter((p) => p.status === req.query.status);
  }
  res.json({ success: true, data: list });
});

app.get('/api/projects/:id', requireAuth, (req, res) => {
  const proj = store.projects.find((p) => p.id === Number(req.params.id));
  if (!proj) return res.status(404).json({ success: false, message: 'Not found' });
  res.json(proj);
});

app.post('/api/projects', requireAuth, (req, res) => {
  const id = store.nextId.project++;
  const newProj = {
    id,
    idperusahaan: req.session.user.idperusahaan,
    idclient: Number(req.body.idclient),
    no_po: req.body.no_po,
    pekerjaan: req.body.pekerjaan,
    rentang_waktu_awal: req.body.rentang_waktu_awal,
    rentang_waktu_akhir: req.body.rentang_waktu_akhir,
    nominal: Number(req.body.nominal || 0),
    pic: req.body.pic || '',
    no_telp_pic: req.body.no_telp_pic || '',
    status: 'sedang berlangsung',
    keterangan: req.body.keterangan || '',
    keterangan_status: 'Project dibuat',
    iduser: req.session.user.id,
  };
  store.projects.unshift(newProj);
  store.trackings.push({
    id: store.nextId.tracking++,
    idproject: id,
    iduser: req.session.user.id,
    status: 'sedang berlangsung',
    keterangan: 'Project dibuat',
    created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
  });
  res.json({ success: true, pesan: 'Data berhasil disimpan', data: newProj });
});

app.put('/api/projects/:id', requireAuth, (req, res) => {
  const proj = store.projects.find((p) => p.id === Number(req.params.id));
  if (!proj) return res.status(404).json({ success: false, pesan: 'Project tidak ditemukan' });
  Object.assign(proj, {
    idclient: Number(req.body.idclient ?? proj.idclient),
    no_po: req.body.no_po ?? proj.no_po,
    pekerjaan: req.body.pekerjaan ?? proj.pekerjaan,
    rentang_waktu_awal: req.body.rentang_waktu_awal ?? proj.rentang_waktu_awal,
    rentang_waktu_akhir: req.body.rentang_waktu_akhir ?? proj.rentang_waktu_akhir,
    nominal: Number(req.body.nominal ?? proj.nominal),
    pic: req.body.pic ?? proj.pic,
    no_telp_pic: req.body.no_telp_pic ?? proj.no_telp_pic,
    keterangan: req.body.keterangan ?? proj.keterangan,
  });
  res.json({ success: true, pesan: 'Data berhasil disimpan', data: proj });
});

app.delete('/api/projects/:id', requireAuth, (req, res) => {
  const idx = store.projects.findIndex((p) => p.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false, pesan: 'Data tidak ditemukan' });
  store.projects.splice(idx, 1);
  res.json({ success: true, pesan: 'Data berhasil di hapus' });
});

app.get('/api/projects/:id/tracking', requireAuth, (req, res) => {
  const data = store.trackings.filter((t) => t.idproject === Number(req.params.id));
  res.json({ success: true, data });
});

app.post('/api/projects/:id/status', requireAuth, (req, res) => {
  const proj = store.projects.find((p) => p.id === Number(req.params.id));
  if (!proj) return res.status(404).json({ success: false, pesan: 'Project tidak ditemukan' });
  proj.status = req.body.status;
  proj.keterangan_status = req.body.keterangan || '';
  store.trackings.push({
    id: store.nextId.tracking++,
    idproject: proj.id,
    iduser: req.session.user.id,
    status: req.body.status,
    keterangan: req.body.keterangan || '',
    created_at: new Date().toISOString().slice(0, 19).replace('T', ' '),
  });
  res.json({ success: true, pesan: 'Data berhasil disimpan' });
});

// Invoices API
app.get('/api/invoices', requireAuth, (req, res) => {
  const today = new Date().toISOString().slice(0, 10);
  let list = store.invoices.map((inv) => {
    const project = store.projects.find((p) => p.id === inv.idproject) || {};
    const client = store.clients.find((c) => c.id === project.idclient) || {};
    return {
      ...inv,
      pekerjaan: project.pekerjaan || '-',
      status: project.status || 'invoice_dibuat',
      nama_perusahaan: client.nama_perusahaan || '-',
    };
  });

  const filter = req.query.filter;
  if (filter === 'telat') {
    list = list.filter((i) => i.tanggal_kadaluarsa < today && i.status !== 'lunas');
  } else if (filter === 'belum_bayar') {
    list = list.filter((i) => i.status !== 'lunas');
  } else if (filter === 'invoice_dikirim') {
    list = list.filter((i) => i.status === 'invoice_dikirim');
  } else if (filter === 'lunas') {
    list = list.filter((i) => i.status === 'lunas');
  }

  res.json({ success: true, data: list });
});

app.post('/api/invoices', requireAuth, (req, res) => {
  const harga = Number(req.body.harga_project || 0);
  const ppn = Number(req.body.ppn || 0);
  const pph = Number(req.body.pph || 0);
  const total = harga + ppn - pph;
  const tglBuat = req.body.tanggal_buat || new Date().toISOString().slice(0, 10);
  const due = new Date(tglBuat + 'T00:00:00');
  due.setDate(due.getDate() + 14);

  const newInv = {
    id: store.nextId.invoice++,
    idperusahaan: req.session.user.idperusahaan,
    idproject: Number(req.body.idproject),
    nomor: req.body.nomor,
    harga_project: harga,
    ppn,
    pph,
    total,
    tanggal_buat: tglBuat,
    tanggal_kadaluarsa: due.toISOString().slice(0, 10),
    tanggal_pelunasan: null,
    additional: req.body.additional || '',
    items: [],
  };
  store.invoices.unshift(newInv);

  const proj = store.projects.find((p) => p.id === Number(req.body.idproject));
  if (proj) {
    proj.status = 'invoice_dibuat';
    proj.nominal = total;
  }

  res.json({ success: true, pesan: 'Data berhasil disimpan', data: newInv });
});

app.post('/api/invoices/:id/lunas', requireAuth, (req, res) => {
  const inv = store.invoices.find((i) => i.id === Number(req.params.id));
  if (!inv) return res.status(404).json({ success: false, pesan: 'Invoice tidak ditemukan' });
  inv.tanggal_pelunasan = new Date().toISOString().slice(0, 10);
  const proj = store.projects.find((p) => p.id === inv.idproject);
  if (proj) proj.status = 'lunas';
  res.json({ success: true, pesan: 'Invoice ditandai lunas' });
});

app.delete('/api/invoices/:id', requireAuth, (req, res) => {
  const idx = store.invoices.findIndex((i) => i.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.invoices.splice(idx, 1);
  res.json({ success: true, pesan: 'Data berhasil di hapus' });
});

// Penjadwalan Personil helpers & API
function enrichJadwal(j) {
  return {
    ...j,
    items: (j.items || []).map((it) => {
      const c = store.clients.find((cl) => cl.id === Number(it.idclient));
      const d = store.daerahProjects.find((dp) => dp.id === Number(it.iddaerahproject));
      const p = store.personils.find((pr) => pr.id === Number(it.idpersonil));
      const pk = store.pekerjaans.find((pkj) => pkj.id === Number(it.idpekerjaan));
      return {
        ...it,
        idclient: Number(it.idclient),
        iddaerahproject: Number(it.iddaerahproject),
        idpersonil: Number(it.idpersonil),
        idpekerjaan: Number(it.idpekerjaan),
        client_nama: c ? c.nama_perusahaan : '-',
        client_alamat: c ? c.alamat : '-',
        daerah_nama: d ? d.nama_daerah : '-',
        personil_nama: p ? p.nama : '-',
        personil_nohp: p ? p.nohp : '-',
        pekerjaan_nama: pk ? pk.nama_pekerjaan : '-',
      };
    }),
  };
}

async function dispatchWhatsApp(jadwal, statusLabel = null) {
  const message = formatWaSchedule(jadwal, statusLabel);
  const waMeUrl = `https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`;
  const nowStr = new Date().toISOString().slice(0, 19).replace('T', ' ');
  let mode = 'preview';
  let apiResponse = null;

  if (process.env.WAPISENDER_API_KEY && process.env.WAPISENDER_DEVICE_KEY) {
    try {
      const resp = await fetch('https://wapisender.id/api/message/send', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          api_key: process.env.WAPISENDER_API_KEY,
          device_key: process.env.WAPISENDER_DEVICE_KEY,
          group: process.env.WAPISENDER_GROUP_ID || '',
          message,
        }),
      });
      apiResponse = await resp.json().catch(() => ({ status: resp.status }));
      mode = 'wapisender';
    } catch (err) {
      apiResponse = { error: err.message };
      mode = 'fallback';
    }
  }

  jadwal.wa_sent_at = nowStr;
  jadwal.wa_status = 'Terkirim';
  return { message, waMeUrl, mode, sent_at: nowStr, apiResponse };
}

app.get('/api/penjadwalan/summary', requireAuth, (req, res) => {
  const tanggal = req.query.tanggal || getOffsetDate(1);
  const matching = store.penjadwalans.filter((j) => j.tanggal === tanggal).map(enrichJadwal);

  // Group jobs ("Daftar Pekerjaan & Detail Personil")
  const jobMap = new Map();
  const scheduledByPersonil = new Map();

  for (const j of matching) {
    for (const it of j.items) {
      const jobKey = `${it.idclient}|${it.iddaerahproject}|${it.waktu}`;
      if (!jobMap.has(jobKey)) {
        jobMap.set(jobKey, {
          jadwal_id: j.id,
          tanggal: j.tanggal,
          revisi: j.revisi,
          idclient: it.idclient,
          client_nama: it.client_nama,
          client_alamat: it.client_alamat,
          iddaerahproject: it.iddaerahproject,
          daerah_nama: it.daerah_nama,
          waktu: it.waktu,
          keterangan: it.keterangan || '-',
          personils: [],
        });
      }
      jobMap.get(jobKey).personils.push({
        idpersonil: it.idpersonil,
        nama: it.personil_nama,
        nohp: it.personil_nohp,
        idpekerjaan: it.idpekerjaan,
        pekerjaan_nama: it.pekerjaan_nama,
      });

      if (!scheduledByPersonil.has(it.idpersonil)) {
        const personilObj = store.personils.find((p) => p.id === it.idpersonil) || {};
        scheduledByPersonil.set(it.idpersonil, {
          id: it.idpersonil,
          nama: it.personil_nama,
          nohp: it.personil_nohp,
          saldo_film_pendek: personilObj.saldo_film_pendek ?? 0,
          saldo_film_panjang: personilObj.saldo_film_panjang ?? 0,
          tugas: [],
        });
      }
      scheduledByPersonil.get(it.idpersonil).tugas.push({
        jadwal_id: j.id,
        client_nama: it.client_nama,
        daerah_nama: it.daerah_nama,
        pekerjaan_nama: it.pekerjaan_nama,
        waktu: it.waktu,
        keterangan: it.keterangan || '-',
      });
    }
  }

  const personilTerjadwal = Array.from(scheduledByPersonil.values());
  const scheduledIds = new Set(scheduledByPersonil.keys());
  const personilBelumTerjadwal = store.personils
    .filter((p) => !scheduledIds.has(p.id))
    .map((p) => {
      const d = store.daerahProjects.find((dp) => dp.id === p.iddaerahproject);
      return {
        ...p,
        daerah_nama: d ? d.nama_daerah : '-',
      };
    });

  res.json({
    success: true,
    tanggal,
    hariIni: getOffsetDate(0),
    besok: getOffsetDate(1),
    schedules: matching,
    daftarPekerjaan: Array.from(jobMap.values()),
    personilTerjadwal,
    personilBelumTerjadwal,
  });
});

app.get('/api/penjadwalan', requireAuth, (req, res) => {
  let list = store.penjadwalans;
  if (req.query.tanggal) {
    list = list.filter((j) => j.tanggal === req.query.tanggal);
  }
  const data = list.map(enrichJadwal);
  res.json({ success: true, data });
});

app.get('/api/penjadwalan/:id', requireAuth, (req, res) => {
  const j = store.penjadwalans.find((item) => item.id === Number(req.params.id));
  if (!j) return res.status(404).json({ success: false, pesan: 'Jadwal tidak ditemukan' });
  res.json({ success: true, data: enrichJadwal(j) });
});

app.post('/api/penjadwalan', requireAuth, async (req, res) => {
  const items = Array.isArray(req.body.items) ? req.body.items : [];
  if (!req.body.tanggal || items.length === 0) {
    return res.status(422).json({ success: false, pesan: 'Tanggal dan minimal 1 penugasan personil wajib diisi.' });
  }

  const newJadwal = {
    id: store.nextId.penjadwalan++,
    idperusahaan: req.session.user.idperusahaan,
    tanggal: req.body.tanggal,
    revisi: 0,
    wa_sent_at: null,
    wa_status: 'Siap Kirim',
    items: items.map((it) => ({
      idclient: Number(it.idclient),
      iddaerahproject: Number(it.iddaerahproject),
      waktu: it.waktu || '08:00 WIB',
      idpersonil: Number(it.idpersonil),
      idpekerjaan: Number(it.idpekerjaan),
      keterangan: it.keterangan || '',
    })),
  };
  store.penjadwalans.unshift(newJadwal);

  let waResult = null;
  if (req.body.sendWa) {
    waResult = await dispatchWhatsApp(newJadwal);
  } else {
    const msg = formatWaSchedule(newJadwal);
    waResult = {
      message: msg,
      waMeUrl: `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`,
      mode: 'preview',
    };
  }

  res.json({
    success: true,
    pesan: req.body.sendWa ? 'Jadwal disimpan & siap dikirim ke WhatsApp' : 'Data jadwal berhasil disimpan',
    data: enrichJadwal(newJadwal),
    wa: waResult,
  });
});

app.put('/api/penjadwalan/:id', requireAuth, async (req, res) => {
  const j = store.penjadwalans.find((item) => item.id === Number(req.params.id));
  if (!j) return res.status(404).json({ success: false, pesan: 'Jadwal tidak ditemukan' });

  const items = Array.isArray(req.body.items) ? req.body.items : [];
  if (!req.body.tanggal || items.length === 0) {
    return res.status(422).json({ success: false, pesan: 'Tanggal dan minimal 1 penugasan personil wajib diisi.' });
  }

  j.tanggal = req.body.tanggal;
  j.revisi = (j.revisi || 0) + 1;
  j.items = items.map((it) => ({
    idclient: Number(it.idclient),
    iddaerahproject: Number(it.iddaerahproject),
    waktu: it.waktu || '08:00 WIB',
    idpersonil: Number(it.idpersonil),
    idpekerjaan: Number(it.idpekerjaan),
    keterangan: it.keterangan || '',
  }));

  let waResult = null;
  if (req.body.sendWa) {
    waResult = await dispatchWhatsApp(j, 'Perubahan');
  } else {
    const msg = formatWaSchedule(j, 'Perubahan');
    waResult = {
      message: msg,
      waMeUrl: `https://api.whatsapp.com/send?text=${encodeURIComponent(msg)}`,
      mode: 'preview',
    };
  }

  res.json({
    success: true,
    pesan: `Jadwal diperbarui (Rev ${j.revisi})`,
    data: enrichJadwal(j),
    wa: waResult,
  });
});

app.get('/api/penjadwalan/:id/wa', requireAuth, (req, res) => {
  const j = store.penjadwalans.find((item) => item.id === Number(req.params.id));
  if (!j) return res.status(404).json({ success: false });
  const message = formatWaSchedule(j);
  res.json({
    success: true,
    message,
    waMeUrl: `https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`,
    wa_status: j.wa_status,
    wa_sent_at: j.wa_sent_at,
  });
});

app.post('/api/penjadwalan/:id/send-wa', requireAuth, async (req, res) => {
  const j = store.penjadwalans.find((item) => item.id === Number(req.params.id));
  if (!j) return res.status(404).json({ success: false, pesan: 'Jadwal tidak ditemukan' });
  const waResult = await dispatchWhatsApp(j);
  res.json({
    success: true,
    pesan: 'Pesan jadwal berhasil diproses untuk WhatsApp',
    ...waResult,
  });
});

app.delete('/api/penjadwalan/:id', requireAuth, (req, res) => {
  const idx = store.penjadwalans.findIndex((item) => item.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.penjadwalans.splice(idx, 1);
  res.json({ success: true, pesan: 'Data berhasil di hapus' });
});

// Timesheets API
app.get('/api/timesheets', requireAuth, (_req, res) => {
  const data = store.timesheets.map((t) => {
    const c = store.clients.find((cl) => cl.id === t.idclient);
    const d = store.daerahProjects.find((dp) => dp.id === t.iddaerahproject);
    return {
      ...t,
      client_nama: c ? c.nama_perusahaan : '-',
      daerah_nama: d ? d.nama_daerah : '-',
    };
  });
  res.json({ success: true, data });
});

app.post('/api/timesheets/:id/approve', requireAuth, (req, res) => {
  const ts = store.timesheets.find((t) => t.id === Number(req.params.id));
  if (!ts) return res.status(404).json({ success: false });
  ts.status = 'disetujui';
  ts.status_daily = 'disetujui';
  res.json({ success: true, pesan: 'TimeSheet disetujui' });
});

app.delete('/api/timesheets/:id', requireAuth, (req, res) => {
  const idx = store.timesheets.findIndex((t) => t.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.timesheets.splice(idx, 1);
  res.json({ success: true, pesan: 'Data berhasil di hapus' });
});

// Personils API
app.get('/api/personils', requireAuth, (_req, res) => {
  const data = store.personils.map((p) => {
    const d = store.daerahProjects.find((dp) => dp.id === p.iddaerahproject);
    return { ...p, daerah_nama: d ? d.nama_daerah : '-' };
  });
  res.json({ success: true, data });
});

app.post('/api/personils', requireAuth, (req, res) => {
  const item = {
    id: store.nextId.personil++,
    idperusahaan: req.session.user.idperusahaan,
    nama: req.body.nama,
    nohp: req.body.nohp,
    saldo_film_pendek: Number(req.body.saldo_film_pendek || 0),
    saldo_film_panjang: Number(req.body.saldo_film_panjang || 0),
    reshoot: 0,
    iddaerahproject: 1,
    status: 'Standby',
  };
  store.personils.unshift(item);
  res.json({ success: true, data: item });
});

app.delete('/api/personils/:id', requireAuth, (req, res) => {
  const idx = store.personils.findIndex((p) => p.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.personils.splice(idx, 1);
  res.json({ success: true });
});

// Barangs API
app.get('/api/barangs', requireAuth, (_req, res) => {
  const data = store.barangs.map((b) => {
    const kat = store.kategoriBarangs.find((k) => k.id === b.idkategoribarang);
    const sat = store.satuans.find((s) => s.id === b.idsatuan);
    return {
      ...b,
      kategori_nama: kat ? kat.nama_kategori : '-',
      satuan_nama: sat ? sat.nama : 'Unit',
    };
  });
  res.json({ success: true, data });
});

app.post('/api/barangs', requireAuth, (req, res) => {
  const item = {
    id: store.nextId.barang++,
    idperusahaan: req.session.user.idperusahaan,
    nama_barang: req.body.nama_barang,
    idkategoribarang: 3,
    no_seri: req.body.no_seri,
    habis_pakai: 'Tidak',
    stok_barang: Number(req.body.stok || 0),
    stok: Number(req.body.stok || 0),
    idsatuan: 5,
    keterangan: 'Ditambahkan melalui modul gudang',
    tanggal_kalibrasi: req.body.tanggal_kalibrasi || '-',
    expired_kalibrasi: req.body.expired_kalibrasi || '-',
  };
  store.barangs.unshift(item);
  res.json({ success: true, data: item });
});

app.delete('/api/barangs/:id', requireAuth, (req, res) => {
  const idx = store.barangs.findIndex((b) => b.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.barangs.splice(idx, 1);
  res.json({ success: true });
});

// Clients API
app.get('/api/clients', requireAuth, (_req, res) => {
  res.json({ success: true, data: store.clients });
});

app.post('/api/clients', requireAuth, (req, res) => {
  const item = {
    id: store.nextId.client++,
    idperusahaan: req.session.user.idperusahaan,
    nama_perusahaan: req.body.nama_perusahaan,
    alamat: req.body.alamat,
    pic: req.body.pic,
    no_telp: req.body.no_telp,
    pic_client: req.body.pic,
    no_telp_client: req.body.no_telp,
    email: req.body.email,
  };
  store.clients.unshift(item);
  res.json({ success: true, data: item });
});

app.delete('/api/clients/:id', requireAuth, (req, res) => {
  const idx = store.clients.findIndex((c) => c.id === Number(req.params.id));
  if (idx === -1) return res.status(404).json({ success: false });
  store.clients.splice(idx, 1);
  res.json({ success: true });
});

// Stub remaining unmigrated Laravel API endpoints per migration guidelines
app.use('/api', (_req, res) => {
  res.status(501).json({ error: 'Not yet migrated' });
});

app.listen(PORT, '0.0.0.0', () => {
  console.log(`TERRA Express server listening on http://0.0.0.0:${PORT}`);
});
