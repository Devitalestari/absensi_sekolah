<?php
// pages/tambah_kelas.php
require_once __DIR__ . '/../templates/header.php';
if(!isset($_SESSION['user'])) { header("Location: /absensi_sekolah/auth/login.php"); exit; }
?>
<div class="card">
  <div class="card-body">
    <h4>Tambah Kelas</h4>
    <form id="formTambahKelas" action="/absensi_sekolah/pages/proses_setup_kelas.php" method="post">
      <div class="mb-3">
        <label>Nama Kelas</label>
        <input name="nama_kelas" id="nama_kelas" class="form-control" placeholder="Contoh: 10 IPA 1" required>
      </div>
      <div class="mb-3">
        <button type="submit" class="btn btn-success">Simpan Kelas</button>
        <button type="button" id="batalBtn" class="btn btn-secondary">Batal</button>
      </div>
    </form>
    <div id="resultMsg" class="mt-2"></div>

    <script>
      (function(){
        const form = document.getElementById('formTambahKelas');
        const result = document.getElementById('resultMsg');
        const batal = document.getElementById('batalBtn');
        batal.addEventListener('click', function(){ window.close(); });

        form.addEventListener('submit', function(e){
          e.preventDefault();
          result.innerText = '';
          const nama = document.getElementById('nama_kelas').value.trim();
          if(!nama){ result.innerText = 'Isi nama kelas'; return; }

          fetch(form.action, {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: new URLSearchParams({ nama_kelas: nama, ajax: '1' }).toString()
          }).then(r=>r.json()).then(res=>{
            if(res.error){ result.innerText = res.error; return; }
            if(res.success){
              // inform opener to refresh (postMessage) and then close
              try{ window.opener && window.opener.postMessage({type:'kelas_added', kelas: res, message: 'Kelas "'+res.nama_kelas+'" berhasil ditambahkan'}, '*'); }catch(e){}
              window.close();
            }
          }).catch(err=>{ console.error(err); result.innerText = 'Gagal menyimpan'; });
        });
      })();
    </script>
  </div>
</div>
<?php require_once __DIR__ . '/../templates/footer.php'; ?>
