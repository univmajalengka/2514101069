function hitung() {
  const k = kolam[document.getElementById('kolam').value];
  const hari = new Date(tanggal.value).getUTCDay();
  const j = hari === 0 || hari === 6 || libur.includes(tanggal.value) ? 'akhir' : 'biasa';
  total.textContent = tanggal.value
    ? 'Rp' + (dewasa.value * k['dewasa_' + j] + anak.value * k['anak_' + j]).toLocaleString('id-ID')
    : 'pilih tanggal dulu';
}
document.querySelector('form').addEventListener('input', hitung);
hitung();
