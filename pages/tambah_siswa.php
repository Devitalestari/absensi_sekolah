<?php
// pages/tambah_siswa.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }

// allow optional kelas_id via query; if not provided, load kelas list for selection
$kelas_id = intval($_GET['kelas_id'] ?? 0);
$kelasList = [];
try{
  $kelasList = $pdo->query("SELECT id, nama_kelas FROM kelas ORDER BY nama_kelas")->fetchAll();
}catch(Exception $e){
  // ignore
}
?>
<div class="card">
  <div class="card-body">
    <h4>Tambah Siswa</h4>
    <form id="formTambahSiswaPopup" action="/absensi_sekolah/pages/proses_tambah_siswa.php" method="post">
      <?php if($kelas_id): ?>
        <input type="hidden" name="kelas_id" id="kelas_id_input" value="<?= $kelas_id ?>">
      <?php else: ?>
        <div class="mb-3">
          <label>Pilih Kelas</label>
          <select name="kelas_id" id="kelas_id_input" class="form-select" required>
            <option value="">-- Pilih Kelas --</option>
            <?php foreach($kelasList as $kk): ?>
              <option value="<?= $kk['id'] ?>"><?= htmlspecialchars($kk['nama_kelas']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="mb-3"><label>NIS (opsional)</label><input name="nis" id="nis" class="form-control" placeholder="NIS"></div>
      <div class="mb-3"><label>Nama Siswa</label><input name="nama" id="nama" class="form-control" placeholder="Nama Siswa" required></div>
      <div class="mb-3">
        <button type="submit" class="btn btn-success">Simpan</button>
        <button type="button" id="batal" class="btn btn-secondary">Batal</button>
      </div>
    </form>
    <div id="msg" class="mt-2"></div>
  </div>
</div>

<script>
(function(){
  const form = document.getElementById('formTambahSiswaPopup');
  const msg = document.getElementById('msg');
  document.getElementById('batal').addEventListener('click', ()=>window.close());

  form.addEventListener('submit', function(e){
    e.preventDefault();
    msg.innerText = '';
    const action = form.action;
    const data = new URLSearchParams(new FormData(form));
    data.append('ajax', '1');
    // client-side check for duplicate NIS
    const nisVal = document.getElementById('nis').value.trim();
    const kelasVal = document.getElementById('kelas_id_input').value || '';
    if(nisVal && kelasVal){
      fetch('/absensi_sekolah/pages/ajax_check_nis.php?kelas_id='+encodeURIComponent(kelasVal)+'&nis='+encodeURIComponent(nisVal))
        .then(r=>r.json()).then(c=>{
          if(c.exists){ msg.innerText = 'NIS sudah terdaftar di kelas ini'; return; }
          // proceed submit if not exists
          postData();
        }).catch(err=>{ console.error(err); postData(); });
      return;
    }
    // no nis or skip check
    postData();

    function postData(){
      fetch(action, {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: data.toString()
      }).then(r=>r.json()).then(res=>{
      if(res.error){ msg.innerText = res.error; return; }
      if(res.success){
        // inform opener
        try{ window.opener && window.opener.postMessage({ type: 'siswa_added', siswa: res.siswa, kelas_id: parseInt( document.getElementById('kelas_id_input').value || 0 ), message: 'Siswa "'+res.siswa.nama+'" berhasil ditambahkan' }, '*'); }catch(e){}
        window.close();
      }
      }).catch(err=>{ console.error(err); msg.innerText = 'Gagal menyimpan'; });
    }
  });
})();
</script>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
