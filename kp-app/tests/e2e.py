#!/usr/bin/env python3
"""Uji alur ujung-ke-ujung lewat HTTP.

Memakai SQLite sementara (skema dikonversi dari database/schema.sql) agar bisa
dijalankan tanpa server MySQL. Jalankan:  python3 tests/e2e.py
Butuh PHP dengan ekstensi pdo_sqlite. Tidak menyentuh database MySQL Anda.
"""
import datetime, http.cookiejar, os, re, shutil, sqlite3, subprocess, sys, tempfile, time
import urllib.error, urllib.parse, urllib.request, uuid
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PORT = int(os.environ.get("TEST_PORT", "8765"))
BASE = f"http://127.0.0.1:{PORT}/index.php"
passed, failed = 0, []


def check(name, condition):
    global passed
    if condition:
        passed += 1
    else:
        failed.append(name)
        print("GAGAL:", name)


def build_db(path):
    sql = (ROOT / "database/schema.sql").read_text()
    sql = re.sub(r"CREATE DATABASE[^;]*;|USE kp_app;", "", sql)
    sql = sql.replace("ENGINE=InnoDB", "")
    sql = re.sub(r"ENUM\([^)]*\)", "TEXT", sql)
    db = sqlite3.connect(path)
    db.executescript(sql)
    db.commit()
    db.close()


class Client:
    def __init__(self):
        self.jar = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(self.jar))
        self.token = ""
        self.last_page = BASE

    def request(self, route, data=None, files=None, referer=None, **params):
        url = BASE + "?" + urllib.parse.urlencode({"r": route, **params})
        headers, body = {}, None
        if data is not None:
            data = dict(data)
            data.setdefault("_token", self.token)
            pairs = [(k, v) for k, val in data.items() for v in (val if isinstance(val, list) else [val])]
            headers["Referer"] = referer or self.last_page  # seperti browser: halaman asal form
            if files:
                boundary = uuid.uuid4().hex
                body = b""
                for k, v in pairs:
                    body += f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode()
                for k, (fname, content) in files.items():
                    body += (f'--{boundary}\r\nContent-Disposition: form-data; name="{k}"; filename="{fname}"\r\n'
                             f"Content-Type: application/pdf\r\n\r\n").encode() + content + b"\r\n"
                body += f"--{boundary}--\r\n".encode()
                headers["Content-Type"] = f"multipart/form-data; boundary={boundary}"
            else:
                body = urllib.parse.urlencode(pairs).encode()
        try:
            res = self.opener.open(urllib.request.Request(url, body, headers))
        except urllib.error.HTTPError as err:
            res = err
        raw = res.read()
        if res.headers.get("Content-Type", "").startswith("text/html"):
            self.last_page = res.geturl()
        text = raw.decode("utf-8", "replace")
        m = re.search(r'name="_token" value="([0-9a-f]+)"', text)
        if m:
            self.token = m.group(1)
        return res.status if hasattr(res, "status") else res.code, text, res.geturl(), res.headers

    def sid(self):
        return next((c.value for c in self.jar if c.name == "KPSESSID"), None)

    def login(self, email, password="password123"):
        self.request("login")
        return self.request("login", {"email": email, "password": password})


def main():
    tmp = Path(tempfile.mkdtemp(prefix="kp-test-"))
    dbfile = tmp / "kp.sqlite"
    build_db(dbfile)
    before = set((ROOT / "storage/proposals").iterdir())
    env = {**os.environ, "DB_DSN": f"sqlite:{dbfile}"}
    log = open(tmp / "server.log", "w+")
    server = subprocess.Popen(["php", "-S", f"127.0.0.1:{PORT}", "-t", str(ROOT / "public")],
                              env=env, stdout=log, stderr=log)
    db = sqlite3.connect(dbfile)
    q = lambda sql, *a: db.execute(sql, a).fetchone()
    try:
        time.sleep(1)
        run(q, db)
    finally:
        server.terminate()
        server.wait()
        log.seek(0)
        errors = [l for l in log.read().splitlines() if re.search(r"PHP (Fatal|Warning|Notice|Deprecated|Parse)|Exception|Warning:|Fatal", l)]
        for line in errors[:20]:
            print(line)
        check("log server bersih dari error PHP", not errors)
        for f in set((ROOT / "storage/proposals").iterdir()) - before:
            f.unlink()
        db.close()
        shutil.rmtree(tmp)
    print(f"\n{passed} lulus, {len(failed)} gagal")
    sys.exit(1 if failed else 0)


def run(q, db):
    today = datetime.datetime.now(datetime.timezone(datetime.timedelta(hours=7))).date()
    tomorrow = today + datetime.timedelta(days=1)
    pdf = b"%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n"

    # ---- 1. Login, sesi, CSRF
    anon = Client()
    s, t, u, _ = anon.request("dashboard")
    check("tamu diarahkan ke login", "r=login" in u and "Silakan masuk" in t)
    sid0 = anon.sid()
    s, t, *_ = anon.request("login", {"email": "andi@kp.test", "password": "salah"})
    check("password salah", "Login gagal" in t)
    s, t2, *_ = anon.request("login", {"email": "tidakada@kp.test", "password": "salah"})
    check("email tak terdaftar: pesan sama", "Login gagal: username atau kata sandi salah." in t2)
    s, t, *_ = anon.request("login", {"email": "", "password": ""})
    check("field login wajib", "wajib diisi" in t)
    s, t, *_ = anon.request("login", {"email": "' OR 1=1 --", "password": "x"})
    check("SQL injection login ditolak", "Login gagal" in t)
    s, *_ = anon.request("login", {"email": "andi@kp.test", "password": "password123", "_token": "x"})
    check("CSRF login", s == 419)

    andi, pa, pb, pj1, pj2, k, bunga, citra, dimas, eka = (Client() for _ in range(10))
    andi.request("login")
    pre = andi.sid()
    s, t, u, _ = andi.login("andi@kp.test")
    check("login berhasil", "r=dashboard" in u and "Andi Pratama" in t)
    check("session id diregenerasi", andi.sid() != pre)
    for client, mail in [(pa, "pa"), (pb, "pembimbing"), (pj1, "penguji1"), (pj2, "penguji2"),
                         (k, "koordinator"), (bunga, "bunga"), (citra, "citra"), (dimas, "dimas"), (eka, "eka")]:
        s, t, u, _ = client.login(mail + "@kp.test")
        check("login " + mail, s == 200 and "r=dashboard" in u)

    # ---- Semua halaman menu tiap role
    pages = {andi: ["dashboard", "kp.index", "kp.create", "proposal.index", "bimbingan.index", "sidang.index", "nilai.mine"],
             pa: ["dashboard", "kp.index"], pb: ["dashboard", "kp.index", "bimbingan.index"],
             pj1: ["dashboard", "sidang.index"], k: ["dashboard", "sidang.index", "kp.index", "laporan.index"]}
    for client, routes in pages.items():
        for r in routes:
            s, *_ = client.request(r)
            check("halaman " + r, s == 200)

    # ---- Hak akses
    for client, r in [(andi, "laporan.index"), (pa, "bimbingan.index"), (pj1, "kp.index"), (k, "nilai.mine"), (pb, "sidang.index")]:
        check("403 " + r, client.request(r)[0] == 403)
    check("KP orang lain 403", andi.request("kp.show", id="KP-0002")[0] == 403)
    check("sidang orang lain 403", andi.request("sidang.show", id="SDG-0004")[0] == 403)
    check("404 rute", andi.request("tidak.ada")[0] == 404)
    check("405 logout GET", andi.request("logout")[0] == 405)
    check("POST role salah 403", andi.request("nilai.finalize", {"id": "SDG-0003"})[0] == 403)
    check("CSRF aksi", andi.request("kp.create", {"judul": "x", "_token": "salah"})[0] == 419)

    # ---- 2. Ajukan judul
    s, t, *_ = andi.request("kp.create", {"judul": "pendek", "instansi": "", "id_dosen_pembimbing": "USR-PA1"})
    check("validasi judul", "minimal 10" in t and "Instansi wajib" in t and "Pilih dosen pembimbing" in t)
    form = {"judul": "Sistem <script>alert(1)</script> Presensi", "instansi": "CV Uji", "id_dosen_pembimbing": "USR-PB1"}
    s, t, u, _ = andi.request("kp.create", form)
    check("judul tersimpan", "berhasil dikirim" in t)
    check("XSS di-escape", "<script>alert" not in t and "&lt;script&gt;" in t)
    kp = q("SELECT id_kp FROM kerja_praktik WHERE id_mahasiswa='USR-M01'")[0]
    s, t, *_ = andi.request("kp.create", form)
    check("pengajuan ganda ditolak", "masih memiliki pengajuan" in t)
    andi.request("kp.edit", {**form, "judul": "Sistem Presensi Karyawan"}, id=kp)
    check("ubah judul", q("SELECT judul FROM kerja_praktik WHERE id_kp=?", kp)[0] == "Sistem Presensi Karyawan")
    andi.request("kp.delete", {"id": kp})
    check("batalkan judul", q("SELECT COUNT(*) FROM kerja_praktik WHERE id_kp=?", kp)[0] == 0)
    andi.request("kp.create", form)
    kp = q("SELECT id_kp FROM kerja_praktik WHERE id_mahasiswa='USR-M01'")[0]
    s, t, *_ = andi.request("bimbingan.create", {"tanggal": str(today), "materi": "Materi awal"})
    check("bimbingan sebelum ACC judul ditolak", "setelah judul disetujui" in t)

    pa.request("kp.show", id=kp)
    s, t, *_ = pa.request("kp.decide", {"id": kp, "keputusan": "tolak", "catatan": ""}, referer=BASE + f"?r=kp.show&id={kp}")
    check("tolak wajib catatan", "Catatan penolakan wajib" in t)
    pa.request("kp.decide", {"id": kp, "keputusan": "tolak", "catatan": "Ruang lingkup terlalu luas"})
    check("judul ditolak", q("SELECT status_judul FROM kerja_praktik WHERE id_kp=?", kp)[0] == "DITOLAK")
    s, t, *_ = pa.request("kp.decide", {"id": kp, "keputusan": "acc"})
    check("keputusan ganda ditolak", "sudah diputuskan" in t)
    andi.request("kp.create", {**form, "judul": "Sistem Presensi Versi Dua"})
    kp = q("SELECT id_kp FROM kerja_praktik WHERE id_mahasiswa='USR-M01' AND status_judul='MENUNGGU'")[0]
    pa.request("kp.decide", {"id": kp, "keputusan": "acc"})
    check("judul disetujui", q("SELECT status_judul FROM kerja_praktik WHERE id_kp=?", kp)[0] == "DISETUJUI")
    s, t, *_ = andi.request("kp.delete", {"id": kp})
    check("hapus judul disetujui ditolak", "selama berstatus MENUNGGU" in t)

    # ---- 3. Proposal
    andi.request("proposal.index")
    for name, content, msg in [("a.txt", b"halo", "hanya dokumen PDF"), ("palsu.pdf", b"bukan pdf", "hanya dokumen PDF"),
                               ("besar.pdf", pdf + b"0" * (2 * 1024 * 1024), "ukuran melebihi")]:
        s, t, *_ = andi.request("proposal.index", {}, files={"file_proposal": (name, content)})
        check("proposal ditolak " + name, msg in t)
    s, t, *_ = andi.request("proposal.index", {}, files={"file_proposal": ("p.pdf", pdf)})
    check("proposal terunggah", "berhasil diunggah (versi 1)" in t)
    first = q("SELECT file_proposal FROM proposal WHERE id_kp=?", kp)[0]
    s, t, *_ = andi.request("proposal.index", {}, files={"file_proposal": ("p2.pdf", pdf)})
    check("versi naik", "versi 2" in t)
    check("file lama dihapus", not (ROOT / "storage/proposals" / first).exists())
    s, t, _, h = andi.request("proposal.download", id=kp)
    check("unduh pemilik", s == 200 and h["Content-Type"] == "application/pdf" and t.startswith("%PDF"))
    check("unduh orang lain 403", bunga.request("proposal.download", id=kp)[0] == 403)
    andi.request("proposal.delete", {"id": kp})
    check("hapus proposal", q("SELECT COUNT(*) FROM proposal WHERE id_kp=?", kp)[0] == 0)

    # ---- 4. Bimbingan (CRUD) dan syarat 4x
    andi.request("bimbingan.index")
    s, t, *_ = andi.request("bimbingan.create", {"tanggal": str(tomorrow), "materi": "x"})
    check("validasi bimbingan", "tidak boleh setelah" in t and "minimal 5" in t)
    andi.request("bimbingan.create", {"tanggal": str(today), "materi": "Materi percobaan"})
    bid = q("SELECT id_bimbingan FROM bimbingan WHERE id_kp=?", kp)[0]
    andi.request("bimbingan.edit", {"tanggal": str(today), "materi": "Materi diperbarui"}, id=bid)
    check("ubah bimbingan", q("SELECT materi FROM bimbingan WHERE id_bimbingan=?", bid)[0] == "Materi diperbarui")
    andi.request("bimbingan.delete", {"id": bid})
    check("hapus bimbingan", q("SELECT COUNT(*) FROM bimbingan WHERE id_kp=?", kp)[0] == 0)
    check("bimbingan orang lain 403", andi.request("bimbingan.delete", {"id": "BIM-0204"})[0] == 403)
    s, t, *_ = bunga.request("sidang.index")
    bunga.request("dashboard")
    s, t, *_ = bunga.request("sidang.apply", {})
    check("sidang ditolak saat ACC 3", "minimal 4 bimbingan" in t and q("SELECT COUNT(*) FROM sidang_kp WHERE id_kp='KP-0002'")[0] == 0)
    pb.request("bimbingan.review", id="BIM-0204")
    s, t, *_ = pb.request("bimbingan.review", {"aksi": "revisi", "catatan_revisi": ""}, id="BIM-0204")
    check("revisi wajib catatan", "Catatan revisi wajib" in t)
    pb.request("bimbingan.review", {"aksi": "revisi", "catatan_revisi": "Tambahkan diagram"}, id="BIM-0204")
    check("revisi tersimpan", q("SELECT catatan_revisi, status_acc FROM bimbingan WHERE id_bimbingan='BIM-0204'") == ("Tambahkan diagram", 0))
    bunga.request("bimbingan.edit", {"tanggal": "2026-11-10", "materi": "Sudah ditambah diagram"}, id="BIM-0204")
    check("revisi mahasiswa reset catatan", q("SELECT catatan_revisi FROM bimbingan WHERE id_bimbingan='BIM-0204'")[0] is None)
    s, t, *_ = pb.request("bimbingan.review", {"aksi": "acc", "catatan_revisi": ""}, id="BIM-0204")
    check("ACC ke-4 membuka syarat", "syarat sidang terpenuhi" in t and
          q("SELECT jumlah_bimbingan_acc, status_bimbingan_valid FROM kerja_praktik WHERE id_kp='KP-0002'") == (4, 1))
    s, t, *_ = bunga.request("bimbingan.delete", {"id": "BIM-0204"})
    check("hapus bimbingan ACC ditolak", "sudah di-ACC" in t)

    # ---- 5. Sidang
    s, t, *_ = bunga.request("sidang.apply", {})
    check("sidang diajukan", "berhasil diajukan" in t)
    sd = q("SELECT id_sidang FROM sidang_kp WHERE id_kp='KP-0002'")[0]
    bunga.request("sidang.cancel", {"id": sd})
    check("batalkan sidang", q("SELECT COUNT(*) FROM sidang_kp WHERE id_kp='KP-0002'")[0] == 0)
    bunga.request("sidang.apply", {})
    sd = q("SELECT id_sidang FROM sidang_kp WHERE id_kp='KP-0002'")[0]
    check("penguji belum ditugaskan 403", pj1.request("sidang.show", id=sd)[0] == 403)
    ref = BASE + f"?r=sidang.show&id={sd}"
    k.request("sidang.show", id=sd)
    s, t, *_ = k.request("sidang.schedule", {"id": sd, "tanggal": "2020-01-01", "ruang": ""}, referer=ref)
    check("validasi jadwal", "tidak boleh sebelum" in t and "Ruang wajib" in t)
    k.request("sidang.schedule", {"id": sd, "tanggal": str(tomorrow), "ruang": "R. 3.1"})
    check("tanpa penguji tetap DIAJUKAN", q("SELECT status_sidang FROM sidang_kp WHERE id_sidang=?", sd)[0] == "DIAJUKAN")
    s, t, *_ = k.request("sidang.examiners", {"id": sd}, referer=ref)
    check("penguji wajib", "minimal satu dosen penguji" in t)
    s, t, *_ = k.request("sidang.examiners", {"id": sd, "penguji[]": ["USR-PB1"]}, referer=ref)
    check("penguji harus role penguji", "minimal satu dosen penguji" in t)
    k.request("sidang.examiners", {"id": sd, "penguji[]": ["USR-PJ1", "USR-PJ2"]})
    check("status DIJADWALKAN", q("SELECT status_sidang FROM sidang_kp WHERE id_sidang=?", sd)[0] == "DIJADWALKAN")
    check("mahasiswa lihat jadwal", "R. 3.1" in bunga.request("sidang.show", id=sd)[1])
    s, t, *_ = pj1.request("sidang.show", id=sd)
    check("penguji lihat data mahasiswa", s == 200 and "Bunga Maharani" in t and "R. 3.1" in t)
    s, t, *_ = pj1.request("nilai.give", {"id": sd, "nilai_angka": "80"}, referer=ref)
    check("nilai sebelum tanggal ditolak", "pada atau setelah tanggal" in t)
    s, t, *_ = bunga.request("proposal.index", {}, files={"file_proposal": ("p.pdf", pdf)})
    check("proposal terkunci", "terkunci" in t)

    # ---- 6. Nilai (sidang Citra hari ini). Samakan tanggal dengan zona waktu aplikasi.
    db.execute("UPDATE sidang_kp SET tanggal=? WHERE id_sidang='SDG-0003'", (str(today),))
    db.commit()
    ref = BASE + "?r=sidang.show&id=SDG-0003"
    k.request("sidang.show", id="SDG-0003")
    s, t, *_ = k.request("nilai.finalize", {"id": "SDG-0003"}, referer=ref)
    check("final sebelum lengkap ditolak", "masih ada penguji" in t)
    s, t, *_ = k.request("sidang.examiners", {"id": "SDG-0003", "penguji[]": ["USR-PJ2"]}, referer=ref)
    check("penguji bernilai tak bisa dilepas", "tidak dapat dilepas" in t)
    s, t, *_ = k.request("sidang.schedule", {"id": "SDG-0003", "tanggal": str(tomorrow), "ruang": "X1"}, referer=ref)
    check("jadwal terkunci", "tidak dapat diubah" in t)
    pj2.request("sidang.show", id="SDG-0003")
    for bad in ["101", "-1", "abc", "50.123", ""]:
        pj2.request("nilai.give", {"id": "SDG-0003", "nilai_angka": bad}, referer=ref)
    check("nilai invalid ditolak", q("SELECT COUNT(*) FROM nilai_sidang WHERE id_sidang='SDG-0003'")[0] == 1)
    pj2.request("nilai.give", {"id": "SDG-0003", "nilai_angka": "90", "catatan": "Bagus"}, referer=ref)
    pj2.request("nilai.give", {"id": "SDG-0003", "nilai_angka": "81,50"}, referer=ref)
    check("nilai diperbarui, tidak ganda", q("SELECT COUNT(*), SUM(nilai_angka) FROM nilai_sidang WHERE id_sidang='SDG-0003'") == (2, 159.5))
    s, t, *_ = k.request("nilai.finalize", {"id": "SDG-0003"}, referer=ref)
    check("final LULUS", "79,75" in t and q("SELECT nilai_akhir, status_kelulusan, status_sidang FROM sidang_kp WHERE id_sidang='SDG-0003'") == (79.75, "LULUS", "SELESAI"))
    s, t, *_ = pj2.request("nilai.give", {"id": "SDG-0003", "nilai_angka": "10"}, referer=ref)
    check("nilai final terkunci", "sudah difinalkan" in t)

    # Batas: 56 = TIDAK LULUS, 56,01 = LULUS
    db.execute("UPDATE sidang_kp SET tanggal=? WHERE id_sidang=?", (str(today), sd))
    db.commit()
    for client, val in [(pj1, "56"), (pj2, "56")]:
        client.request("sidang.show", id=sd)
        client.request("nilai.give", {"id": sd, "nilai_angka": val})
    k.request("nilai.finalize", {"id": sd})
    check("56 = TIDAK LULUS", q("SELECT status_kelulusan FROM sidang_kp WHERE id_sidang=?", sd)[0] == "TIDAK LULUS")
    s, t, *_ = bunga.request("kp.create")
    check("gagal sidang boleh ajukan lagi", "Kirim pengajuan" in t)
    db.execute("UPDATE sidang_kp SET status_sidang='DIJADWALKAN', status_kelulusan='BELUM DINILAI', nilai_akhir=NULL WHERE id_sidang=?", (sd,))
    db.commit()
    pj2.request("nilai.give", {"id": sd, "nilai_angka": "56.02"})
    k.request("nilai.finalize", {"id": sd})
    check("56,01 = LULUS", q("SELECT nilai_akhir, status_kelulusan FROM sidang_kp WHERE id_sidang=?", sd) == (56.01, "LULUS"))

    # ---- 7. Lihat nilai
    s, t, *_ = citra.request("nilai.mine")
    check("mahasiswa lihat nilai", "79,75" in t and "LULUS" in t)
    check("nilai belum ada", "nilai belum tersedia" in andi.request("nilai.mine")[1].lower())

    # ---- 8. Laporan
    k.request("laporan.index")
    s, t, *_ = k.request("laporan.generate", {"periode": "2026-13"})
    check("validasi periode", "Periode harus berformat" in t)
    s, t, *_ = k.request("laporan.generate", {"periode": "2026"})
    check("laporan dibuat", "Citra Ramadhani" in t and "Total pengajuan" in t)
    lap = q("SELECT id_laporan FROM laporan_rekap")[0]
    db.execute("UPDATE kerja_praktik SET instansi='=HYPERLINK(1)' WHERE id_kp='KP-0005'")
    db.commit()
    s, t, _, h = k.request("laporan.export", id=lap)
    check("ekspor CSV", "text/csv" in h["Content-Type"] and "NIM,Nama" in t and "'=HYPERLINK" in t)
    s, t, *_ = k.request("laporan.generate", {"periode": "2020"})
    check("laporan kosong", "Tidak ada pengajuan" in t)
    k.request("laporan.delete", {"id": lap})
    check("hapus laporan", q("SELECT COUNT(*) FROM laporan_rekap WHERE id_laporan=?", lap)[0] == 0)

    # ---- Pencarian, filter, paginasi
    t = k.request("kp.index", q="Antrean")[1]
    check("pencarian", "Citra" in t and "Eka Putri" not in t)
    check("wildcard di-escape", "Tidak ada pengajuan" in k.request("kp.index", q="%%%")[1])
    check("filter status", "Dimas" not in k.request("kp.index", status="MENUNGGU")[1])
    for i in range(12):
        db.execute("INSERT INTO kerja_praktik (id_kp,id_mahasiswa,id_dosen_pa,id_dosen_pembimbing,judul,instansi,tanggal_pengajuan,status_judul) "
                   "VALUES (?, 'USR-M05','USR-PA1','USR-PB2','Data paginasi uji','X','2025-01-01','DITOLAK')", (f"KP-P{i}",))
    db.commit()
    t = k.request("kp.index", page=2)[1]
    check("paginasi", "halaman 2 dari 2" in t)
    check("parameter array aman", k.request("kp.index", **{"q[]": "a"})[0] == 200)

    # ---- Logout
    old = andi.sid()
    andi.request("dashboard")
    s, t, u, _ = andi.request("logout", {})
    check("logout", "Anda telah keluar" in t and andi.sid() != old)
    check("akses setelah logout", "r=login" in andi.request("dashboard")[2])


if __name__ == "__main__":
    main()
