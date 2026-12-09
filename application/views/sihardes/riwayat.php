<?php if (empty($daftar)): ?>
  <div class="card empty">Belum ada periode. <a href="<?= site_url('sihardes/unggah') ?>">Unggah data pertama</a>.</div>
<?php else: ?>
<div class="tw"><table>
  <thead><tr><th>Periode</th><th>File Asal</th><th>Dibuat</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($daftar as $d): ?>
    <tr>
      <td><b><?= html_escape($d['nama']) ?></b> <span class="hint"><?= html_escape($d['jenis']) ?></span> <?= $d['id'] === $p ? '<span class="pill">aktif</span>' : '' ?><?= $this->periode->terkunci($d['id']) ? ' <span class="pill" style="background:#fde8e8;color:#b42318">terkunci</span>' : '' ?></td>
      <td><?= html_escape($d['file_asal']) ?></td>
      <td style="white-space:nowrap"><?= $d['dibuat'] ?></td>
      <td style="white-space:nowrap">
        <a class="btn alt" href="<?= site_url('sihardes/data_asli?p=' . $d['id']) ?>">Buka</a>
        <a class="btn alt" href="<?= site_url('sihardes/unduh_data/' . $d['id']) ?>" title="Unduh file Excel asli yang diunggah (<?= html_escape($d['file_asal']) ?>)">Excel</a>
        <?= form_open('sihardes/kunci/' . $d['id'], array('style' => 'display:inline')) ?>
          <button class="btn alt" type="submit" title="Periode terkunci: akun kabupaten tidak bisa mengubah alasan"><?= $this->periode->terkunci($d['id']) ? 'Buka kunci' : 'Kunci' ?></button>
        <?= form_close() ?>
        <?= form_open('sihardes/hapus/' . $d['id'], array('style' => 'display:inline')) ?>
          <button class="btn red" type="submit">Hapus</button>
        <?= form_close() ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php endif; ?>