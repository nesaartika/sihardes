<?php $peran = array('admin' => 'Admin', 'kabupaten' => 'Kabupaten'); ?>
<?php if ( ! empty($sandi_baru)): ?>
  <div class="card" style="border-left:4px solid var(--ok);margin-bottom:14px">
    <b>Kata sandi sementara untuk <?= html_escape($sandi_baru['email']) ?></b><br>
    <span style="font-size:20px;font-family:monospace;letter-spacing:1px"><?= html_escape($sandi_baru['sandi']) ?></span>
    <div class="hint">Catat dan berikan kepada yang bersangkutan sekarang; kata sandi ini tidak akan ditampilkan lagi. Akun admin diminta menggantinya saat masuk pertama kali; akun kabupaten memakai sandi ini terus sampai admin provinsi menggantinya.</div>
  </div>
<?php endif; ?>
<?php if ( ! empty($galat)): ?><div class="err"><?= html_escape($galat) ?></div><?php endif; ?>

<div class="card" style="margin-bottom:16px">
  <h2>Tambah akun</h2>
  <?= form_open('sihardes/pengguna_tambah', array('class' => 'bar', 'style' => 'margin:0')) ?>
    <input type="text" name="email" placeholder="email<?= $domain !== '' ? '@' . html_escape($domain) : '' ?>" required style="min-width:260px">
    <input type="text" name="nama" placeholder="Nama pemilik akun" required>
    <select name="role" id="role">
      <option value="kabupaten">Kabupaten</option><option value="admin">Admin</option>
    </select>
    <select name="kab" id="kab"><option value="">Pilih kabupaten</option>
      <?php foreach ($kab_daftar as $kd => $nm): ?><option value="<?= $kd ?>"><?= html_escape($nm) ?></option><?php endforeach; ?></select>
    <input type="text" name="sandi" placeholder="Kata sandi" required autocomplete="off" style="min-width:210px">
    <button class="btn" type="submit">Buat akun</button>
  <?= form_close() ?>
  <div class="hint">Kata sandi akun kabupaten ditentukan di sini oleh admin provinsi; akun kabupaten tidak bisa mengubahnya sendiri. Login boleh memakai email lengkap atau nama depannya saja.<?= $domain !== '' ? ' Email harus berdomain @' . html_escape($domain) . '.' : '' ?></div>
</div>

<div class="tw"><table>
  <thead><tr><th>Email / Nama pengguna</th><th>Nama</th><th>Role</th><th>Kabupaten</th><th>Status</th><th>Terakhir masuk</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($akun as $a): $saya = (int) $a['id'] === (int) $this->session->userdata('user_id'); ?>
    <tr>
      <td><?= html_escape($a['username']) ?><?= $saya ? ' <span class="pill">Anda</span>' : '' ?></td>
      <td><?= html_escape($a['nama']) ?></td>
      <td><span class="badge <?= $a['role'] === 'admin' ? 'hd' : 'hkd' ?>"><?= html_escape(isset($peran[$a['role']]) ? $peran[$a['role']] : $a['role']) ?></span></td>
      <td><?= $a['kab'] ? html_escape(Sihardes_harga::nama_kab((int) $a['kab'])) : '-' ?></td>
      <td><?= $a['aktif'] ? '<span class="badge sudah">Aktif</span>' : '<span class="badge bahaya">Nonaktif</span>' ?>
          <?= ($a['wajib_ganti'] && $a['role'] === 'admin') ? '<div class="hint">belum ganti sandi</div>' : '' ?></td>
      <td class="hint"><?= $a['terakhir_login'] ? date('d-m-Y H:i', strtotime($a['terakhir_login'])) : 'belum pernah' ?></td>
      <td style="white-space:nowrap">
        <?= form_open('sihardes/pengguna_sandi/' . $a['id'], array('style' => 'display:inline')) ?>
          <input type="text" name="sandi" placeholder="Sandi baru" autocomplete="off" style="width:120px;padding:6px 8px;border:1px solid var(--br);border-radius:8px;background:var(--inp);color:var(--tx)">
          <button class="btn alt" type="submit" title="Tetapkan kata sandi ini untuk akun">Atur sandi</button>
        <?= form_close() ?>
        <a class="btn alt" href="<?= site_url('sihardes/pengguna_edit/' . $a['id']) ?>">Edit</a>
        <?php if ( ! $saya): ?>
        <?php if ( ! $a['aktif']): ?>
        <?= form_open('sihardes/pengguna_aktif/' . $a['id'], array('style' => 'display:inline')) ?>
          <button class="btn alt" type="submit">Aktifkan</button>
        <?= form_close() ?>
        <?php endif; ?>
        <?= form_open('sihardes/pengguna_hapus/' . $a['id'], array('style' => 'display:inline', 'class' => 'hapus-akun', 'data-nama' => html_escape($a['username']))) ?>
          <button class="btn red" type="submit">Hapus</button>
        <?= form_close() ?>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<script>
(function(){
  var r = document.getElementById('role'), k = document.getElementById('kab');
  function atur(){ k.style.display = r.value === 'kabupaten' ? '' : 'none'; }
  r.addEventListener('change', atur); atur();
})();
</script>

<style>
  .mdl{position:fixed;inset:0;background:rgba(0,0,0,.45);display:flex;align-items:center;justify-content:center;z-index:100}
  .mdl[hidden]{display:none}
  .mdl-box{background:var(--card);color:var(--tx);border-radius:12px;padding:22px;width:92%;max-width:420px;box-shadow:0 10px 30px rgba(0,0,0,.3)}
  .mdl-box h3{margin:0 0 8px;font-size:17px}
  .mdl-box p{margin:0 0 18px;color:var(--mut)}
  #mdlHapus:disabled{opacity:.4;cursor:not-allowed}
  .mdl-aksi{display:flex;justify-content:flex-end;gap:10px}
</style>
<div class="mdl" id="mdl" hidden>
  <div class="mdl-box" role="dialog" aria-modal="true" aria-labelledby="mdlJudul">
    <h3 id="mdlJudul"></h3>
    <p id="mdlIsi" style="margin-bottom:10px"></p>
    <p style="margin:0 0 8px"><span id="mdlLabel"></span> <b id="mdlNama"></b> untuk melanjutkan.</p>
    <input type="text" id="mdlKetik" autocomplete="off" style="width:100%;margin-bottom:18px;padding:8px 10px;border:1px solid var(--mut,#999);border-radius:8px;background:transparent;color:inherit">
    <div class="mdl-aksi">
      <button type="button" class="btn alt" id="mdlBatal">Batal</button>
      <button type="button" class="btn red" id="mdlHapus"></button>
    </div>
  </div>
</div>
<script>
(function(){
  var mdl = document.getElementById('mdl'), form = null, kata = '';
  function tutup(){ mdl.hidden = true; form = null; }
  var cfg = {judul: 'Hapus akun?', isi: function(f){ return 'Akun "' + f.dataset.nama + '" akan dihapus dan tidak bisa dikembalikan.'; }, label: 'Ketik username', tombol: 'Hapus'};
  document.querySelectorAll('form.hapus-akun').forEach(function(f){
    f.addEventListener('submit', function(e){
      e.preventDefault();
      form = f; kata = f.dataset.nama;
      document.getElementById('mdlJudul').textContent = cfg.judul;
      document.getElementById('mdlIsi').textContent = cfg.isi(f);
      document.getElementById('mdlLabel').textContent = cfg.label;
      document.getElementById('mdlNama').textContent = kata;
      document.getElementById('mdlHapus').textContent = cfg.tombol;
      var kt = document.getElementById('mdlKetik'); kt.value = ''; document.getElementById('mdlHapus').disabled = true;
      mdl.hidden = false;
      kt.focus();
    });
  });
  document.getElementById('mdlKetik').addEventListener('input', function(){
    document.getElementById('mdlHapus').disabled = this.value.trim().toLowerCase() !== kata.trim().toLowerCase();
  });
  document.getElementById('mdlBatal').addEventListener('click', tutup);
  document.getElementById('mdlHapus').addEventListener('click', function(){ if (form && !this.disabled) { var f = form; form = null; f.submit(); } });
  mdl.addEventListener('click', function(e){ if (e.target === mdl) tutup(); });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') tutup(); });
})();
</script>