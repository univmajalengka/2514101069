const pop = document.createElement('dialog');
pop.className = 'pop';
pop.innerHTML = '<h3></h3><p></p><button type="button" class="tidak">Tidak, kembali</button> <button type="button" class="ya"></button>';
document.body.appendChild(pop);
let tombol;
document.querySelectorAll('[data-judul]').forEach(b => b.addEventListener('click', e => {
  e.preventDefault();
  tombol = b;
  pop.querySelector('h3').textContent = b.dataset.judul;
  pop.querySelector('p').textContent = b.dataset.pesan;
  pop.querySelector('.ya').textContent = b.dataset.ya;
  pop.showModal();
}));
pop.querySelector('.tidak').onclick = () => pop.close();
pop.querySelector('.ya').onclick = () => {
  pop.close();
  // kirim form beserta nilai tombol yang diklik (batal/hapus)
  const input = document.createElement('input');
  input.type = 'hidden';
  input.name = tombol.name;
  input.value = tombol.value;
  tombol.form.appendChild(input);
  tombol.form.submit();
};
