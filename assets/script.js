// assets/script.js
document.addEventListener('DOMContentLoaded', function(){
  const buatBtn = document.getElementById('buatPertemuan');
  if(buatBtn){
    buatBtn.addEventListener('click', function(e){
      e.preventDefault();
      const kelas_id = document.getElementById('kelas_id').value;
      const mapel = document.getElementById('mapel').value;
      const nomor = document.getElementById('nomor').value;
      const tanggal = document.getElementById('tanggal').value;
      if(!kelas_id || !mapel) return alert('Pilih kelas dan isi mapel');

      fetch('/absensi_sekolah/pages/proses_absensi.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: new URLSearchParams({
          action: 'buat_pertemuan',
          kelas_id, mapel, nomor, tanggal
        })
      }).then(r=>r.json()).then(res=>{
        if(res.error) return alert(res.error);
        document.getElementById('daftarSiswaArea').style.display = 'block';
        document.getElementById('pertemuan_id').value = res.pertemuan_id;
        const tbody = document.getElementById('tBody');
        tbody.innerHTML = '';
        let i=1;
        res.siswa.forEach(s=>{
          const tr = document.createElement('tr');
          tr.innerHTML = `<td>${i}</td>
            <td>${escapeHtml(s.nama)}<input type="hidden" name="siswa_ids[]" value="${s.id}"></td>
            <td>
              <select name="status_${s.id}" class="form-select form-select-sm">
                <option value="Hadir">Hadir</option>
                <option value="Sakit">Sakit</option>
                <option value="Izin">Izin</option>
                <option value="Alpa">Alpa</option>
              </select>
            </td>
            <td><input name="ket_${s.id}" class="form-control form-control-sm ket-input"></td>`;
          tbody.appendChild(tr);

          // add automatic fill of keterangan when status is Sakit/Izin/Alpa
          const selectEl = tr.querySelector('select');
          const ketInput = tr.querySelector('.ket-input');
          if(selectEl && ketInput){
            selectEl.addEventListener('change', function(){
              const val = selectEl.value;
              if((val === 'Sakit' || val === 'Izin' || val === 'Alpa') && (!ketInput.value || ketInput.value.trim() === '')){
                ketInput.value = s.nama;
              }
            });
          }

          i++;
        });
      }).catch(err=>{ console.error(err); alert('Gagal membuat pertemuan'); });
    });

    const simpanBtn = document.getElementById('simpanAbsensi');
    if(simpanBtn){
      simpanBtn.addEventListener('click', function(e){
        e.preventDefault();
        const pertemuan_id = document.getElementById('pertemuan_id').value;
        const rows = document.querySelectorAll('#tBody tr');
        const data = {};
        rows.forEach(r=>{
          const siswaId = r.querySelector('input[type=hidden]').value;
          const statusEl = r.querySelector('select');
          const ketEl = r.querySelector('input[type=text], textarea, input.form-control-sm');
          const status = statusEl ? statusEl.value : 'Alpa';
          const ket = ketEl ? ketEl.value : '';
          data[siswaId] = {status: status, keterangan: ket};
        });

        // include kelas/mapel/tanggal/jam_ke so server has required fields
        const kelasId = document.getElementById('kelas_id') ? document.getElementById('kelas_id').value : '';
        const mapelVal = document.getElementById('mapel') ? document.getElementById('mapel').value : '';
        const tanggalVal = document.getElementById('tanggal') ? document.getElementById('tanggal').value : '';
        const jamKeVal = document.getElementById('nomor') ? document.getElementById('nomor').value : '';
        fetch('/absensi_sekolah/pages/proses_absensi.php', {
          method: 'POST',
          headers: {'Content-Type':'application/x-www-form-urlencoded'},
          body: new URLSearchParams({
            action: 'simpan_absensi',
            pertemuan_id: pertemuan_id,
            kelas_id: kelasId,
            mapel: mapelVal,
            tanggal: tanggalVal,
            jam_ke: jamKeVal,
            data: JSON.stringify(data)
          })
        }).then(r=>r.json()).then(res=>{
          if(res.error){ showToast(res.error, 'danger'); return; }
          showToast('Absensi tersimpan', 'success');
          setTimeout(()=> window.location.href = '/absensi_sekolah/pages/riwayat.php', 800);
        }).catch(err=>{ console.error(err); showToast('Gagal simpan', 'danger'); });
      });
    }
  }

  // listen to postMessage from popup (tambah_kelas) to refresh kelas dropdown immediately
  window.addEventListener('message', function(e){
    try{
      const d = e.data;
      if(!d || (d.type !== 'kelas_added' && d.type !== 'siswa_added')) return;
      // if kelas_added: refresh kelas dropdown
      if(d.type === 'kelas_added'){
        fetch('/absensi_sekolah/pages/ajax_get_kelas.php')
          .then(r=>r.json())
          .then(list=>{
            const sel = document.getElementById('kelas_id');
            if(!sel) return;
            const cur = sel.value;
            sel.innerHTML = '<option value="">-- Pilih Kelas --</option>';
            list.forEach(k=>{
              const opt = document.createElement('option');
              opt.value = k.id;
              opt.textContent = k.nama_kelas;
              sel.appendChild(opt);
            });
            try{ sel.value = cur; }catch(e){}
          }).catch(err=>console.error('Gagal load kelas:', err));
        return;
      }

      // if siswa_added: if daftarSiswaArea visible and selected kelas matches, append new row
      if(d.type === 'siswa_added'){
        const siswa = d.siswa;
        const kelasId = String(d.kelas_id || '');
        const sel = document.getElementById('kelas_id');
        const curK = sel ? String(sel.value) : '';
        const daftarVisible = document.getElementById('daftarSiswaArea') && document.getElementById('daftarSiswaArea').style.display !== 'none';
        if(daftarVisible && curK && kelasId && curK === kelasId){
          // append to tBody so when user creates pertemuan it will include this student
          const tbody = document.getElementById('tBody');
          if(tbody){
            // compute next index
            const idx = tbody.querySelectorAll('tr').length + 1;
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${idx}</td>
              <td>${escapeHtml(siswa.nama)}<input type="hidden" name="siswa_ids[]" value="${siswa.id}"></td>
              <td>
                <select name="status_${siswa.id}" class="form-select form-select-sm">
                  <option value="Hadir">Hadir</option>
                  <option value="Sakit">Sakit</option>
                  <option value="Izin">Izin</option>
                  <option value="Alpa">Alpa</option>
                </select>
              </td>
              <td><input name="ket_${siswa.id}" class="form-control form-control-sm ket-input" value=""></td>`;
            tbody.appendChild(tr);
            // attach change listener to fill keterangan when Sakit/Izin/Alpa
            const selectEl = tr.querySelector('select');
            const ketInput = tr.querySelector('.ket-input');
            if(selectEl && ketInput){
              selectEl.addEventListener('change', function(){
                const val = selectEl.value;
                if((val === 'Sakit' || val === 'Izin' || val === 'Alpa') && (!ketInput.value || ketInput.value.trim() === '')){
                  ketInput.value = siswa.nama;
                }
              });
            }
            // show toast and focus mapel
            showToast(d.message || 'Siswa baru ditambahkan', 'success');
            try{ document.getElementById('mapel') && document.getElementById('mapel').focus(); }catch(e){}
          }
        } else {
          // if not visible or different kelas, show toast
          showToast(d.message || 'Siswa baru ditambahkan', 'success');
          try{ document.getElementById('mapel') && document.getElementById('mapel').focus(); }catch(e){}
        }
      }
    }catch(err){ return; }
  });

  // Button to open tambah kelas popup from absensi page and refresh kelas dropdown when closed
  const btnTambahKelas = document.getElementById('btnTambahKelas');
  if(btnTambahKelas){
    btnTambahKelas.addEventListener('click', function(){
      const popup = window.open('/absensi_sekolah/pages/tambah_kelas.php', 'tambahKelas', 'width=700,height=500');
      const timer = setInterval(function(){
        if(!popup || popup.closed){
          clearInterval(timer);
          // fetch updated kelas list
          fetch('/absensi_sekolah/pages/ajax_get_kelas.php')
            .then(r=>r.json())
            .then(list=>{
              const sel = document.getElementById('kelas_id');
              if(!sel) return;
              const cur = sel.value;
              sel.innerHTML = '<option value="">-- Pilih Kelas --</option>';
              list.forEach(k=>{
                const opt = document.createElement('option');
                opt.value = k.id;
                opt.textContent = k.nama_kelas;
                sel.appendChild(opt);
              });
              // try to restore previous selection
              try{ sel.value = cur; }catch(e){}
            }).catch(err=>console.error('Gagal load kelas:', err));
        }
      }, 500);
    });
  }

    // Button to open tambah siswa popup from absensi page
    const btnTambahSiswa = document.getElementById('btnTambahSiswa');
    if(btnTambahSiswa){
      btnTambahSiswa.addEventListener('click', function(){
        const sel = document.getElementById('kelas_id');
        const kelasId = sel ? sel.value : '';
        const url = '/absensi_sekolah/pages/tambah_siswa.php' + (kelasId ? ('?kelas_id='+encodeURIComponent(kelasId)) : '');
        window.open(url, 'tambahSiswa', 'width=700,height=500');
      });
    }

  // AJAX tambah siswa pada halaman lihat_kelas.php
  const formTambah = document.getElementById('formTambahSiswa');
  if(formTambah){
    formTambah.addEventListener('submit', function(e){
      e.preventDefault();
      const action = formTambah.getAttribute('action');
      const formData = new URLSearchParams(new FormData(formTambah));
      formData.append('ajax', '1');
      fetch(action, {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: formData.toString()
      }).then(r=>r.json()).then(res=>{
        if(res.error) return alert(res.error || 'Gagal menambah siswa');
        if(res.success){
          const s = res.siswa;
          const tbody = document.getElementById('siswaList');
          if(tbody){
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${escapeHtml(s.nis || '')}</td>
              <td>${escapeHtml(s.nama)}</td>
              <td>
                <form style="display:inline" method="post" action="/absensi_sekolah/pages/proses_hapus_siswa.php" onsubmit="return confirm('Hapus siswa?')">
                  <input type="hidden" name="id" value="${s.id}">
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>`;
            tbody.appendChild(tr);
          }
          // clear inputs
          formTambah.querySelector('input[name="nis"]').value = '';
          formTambah.querySelector('input[name="nama"]').value = '';
          showToast('Siswa berhasil ditambahkan', 'success');
        }
      }).catch(err=>{ console.error(err); showToast('Gagal menambah siswa', 'danger'); });
    });
  }
});

function escapeHtml(s){
  if(!s) return '';
  return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// helper to show bootstrap toast
function showToast(message, type='info', timeout=4000){
  // type can be 'info','success','danger','warning'
  const container = document.getElementById('toastContainer');
  if(!container) return; 
  const toastId = 'toast_' + Date.now();
  const bgClass = type === 'success' ? 'bg-success text-white' : (type === 'danger' ? 'bg-danger text-white' : (type==='warning'?'bg-warning text-dark':'bg-primary text-white'));
  const html = `
    <div id="${toastId}" class="toast ${bgClass}" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body">${escapeHtml(message)}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>`;
  const tmp = document.createElement('div'); tmp.innerHTML = html;
  const node = tmp.firstElementChild;
  container.appendChild(node);
  const toast = new bootstrap.Toast(node, {delay: timeout});
  toast.show();
  node.addEventListener('hidden.bs.toast', ()=>{ try{ node.remove(); }catch(e){} });
}
