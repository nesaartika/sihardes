<?php
$label = array('login' => 'Masuk', 'login_gagal' => 'Gagal masuk', 'logout' => 'Keluar', 'ganti_sandi' => 'Ganti sandi',
               'unggah' => 'Unggah data', 'isi_alasan' => 'Isi alasan', 'unduh' => 'Unduh Excel', 'hapus_periode' => 'Hapus periode',
               'buat_akun' => 'Buat akun', 'reset_sandi' => 'Reset sandi', 'ubah_akun' => 'Ubah akun', 'pilih_komoditas' => 'Pilih komoditas', 'reset_log' => 'Reset log', 'edit_akun' => 'Edit akun', 'hapus_akun' => 'Hapus akun', 'kunci_periode' => 'Kunci periode', 'buka_kunci' => 'Buka kunci');
?>
<div class="bar">
  <input type="text" id="q" placeholder="Cari keterangan atau pengguna...">
  <select id="faksi"><option value="">Semua aktivitas</option>
    <?php foreach ($label as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
  <span class="hint" id="cnt"></span>
  <?= form_open('sihardes/aktivitas_reset', array('style' => 'display:inline-flex;gap:8px;margin-left:auto', 'class' => 'reset-log', 'data-nama' => 'reset')) ?>
    <select name="hari">
      <option value="0">Semua log</option>
      <option value="30">Lebih dari 30 hari</option>
      <option value="90">Lebih dari 90 hari</option>
    </select>
    <button class="btn red" type="submit">Reset log</button>
  <?= form_close() ?>
</div>
<div class="tw"><table id="tbl">
  <thead><tr><th style="width:160px">Waktu</th><th style="width:120px">Pengguna</th><th style="width:150px">Aktivitas</th><th>Keterangan</th><th style="width:110px">IP</th></tr></thead>
  <tbody>
  <?php if (empty($log)): ?>
    <tr><td colspan="5" class="empty">Belum ada aktivitas tercatat.</td></tr>
  <?php endif; ?>
  <?php foreach ($log as $l): $b = in_array($l['aksi'], array('hapus_periode', 'login_gagal'), true) ? 'bahaya' : ($l['aksi'] === 'unggah' ? 'hd' : 'stabil'); ?>
    <tr data-aksi="<?= html_escape($l['aksi']) ?>" data-q="<?= html_escape(strtolower($l['username'] . ' ' . $l['keterangan'])) ?>">
      <td><?= date('d-m-Y H:i:s', strtotime($l['waktu'])) ?></td>
      <td><?= html_escape($l['username']) ?></td>
      <td><span class="badge <?= $b ?>"><?= html_escape(isset($label[$l['aksi']]) ? $label[$l['aksi']] : $l['aksi']) ?></span></td>
      <td><?= html_escape($l['keterangan']) ?></td>
      <td class="hint"><?= html_escape($l['ip']) ?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<p class="hint">Menampilkan maksimal 500 aktivitas terbaru.</p>
<script>
(function(){
  var rows = [].slice.call(document.querySelectorAll('#tbl tbody tr[data-aksi]')), q = document.getElementById('q'),
      fa = document.getElementById('faksi'), cnt = document.getElementById('cnt');
  function saring(){
    var t = q.value.trim().toLowerCase(), n = 0;
    rows.forEach(function(r){
      var ok = (!t || r.dataset.q.indexOf(t) > -1) && (!fa.value || r.dataset.aksi === fa.value);
      r.style.display = ok ? '' : 'none'; if (ok) n++;
    });
    cnt.textContent = n + ' dari ' + rows.length + ' aktivitas';
  }
  q.addEventListener('input', saring); fa.addEventListener('change', saring); saring();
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
  var cfg = {judul: 'Reset log?', isi: function(f){ var s = f.querySelector('select[name=hari]'); return 'Log aktivitas (' + s.options[s.selectedIndex].text.toLowerCase() + ') akan dihapus dan tidak bisa dikembalikan.'; }, label: 'Ketik kata', tombol: 'Reset log'};
  document.querySelectorAll('form.reset-log').forEach(function(f){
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