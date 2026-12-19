// Efek muncul saat di-scroll
const pengamat = new IntersectionObserver(daftar => daftar.forEach(d => {
  if (d.isIntersecting) d.target.classList.add('tampil');
}));
document.querySelectorAll('.muncul').forEach(el => pengamat.observe(el));

// Efek mengetik
const el = document.querySelector('.ketik');
if (el) {
  const teks = el.dataset.teks;
  let i = 0;
  el.textContent = '';
  const ketik = () => {
    el.textContent = teks.slice(0, ++i);
    if (i < teks.length) setTimeout(ketik, 100);
  };
  ketik();
}

// Tombol geser proyek
const rak = document.querySelector('.rak');
document.querySelectorAll('.tombol button').forEach(t => t.addEventListener('click', () => {
  rak.scrollBy({ left: t.dataset.arah * 274, behavior: 'smooth' });
}));

// Achievement: klik titik tahun di peta -> tampilkan rincian
const titik = document.querySelectorAll('.titik');
titik.forEach(t => t.addEventListener('click', () => {
  const buka = !t.classList.contains('aktif');
  titik.forEach(x => { x.classList.remove('aktif'); x.setAttribute('aria-expanded', 'false'); });
  document.querySelectorAll('.rincian').forEach(r => r.hidden = true);
  if (buka) {
    t.classList.add('aktif'); t.setAttribute('aria-expanded', 'true');
    document.getElementById('th-' + t.dataset.tahun).hidden = false;
  }
}));

// Organisasi: klik organisasi di layar -> tampilkan gambar & peran
const menuOrg = document.querySelector('.menu-org');
const detailOrg = document.querySelectorAll('.detail-org');
const tutupOrg = () => { detailOrg.forEach(d => d.hidden = true); if (menuOrg) menuOrg.hidden = false; };
document.querySelectorAll('[data-org]').forEach(b => b.addEventListener('click', () => {
  menuOrg.hidden = true;
  document.getElementById('org-' + b.dataset.org).hidden = false;
}));
document.querySelectorAll('.kembali').forEach(b => b.addEventListener('click', tutupOrg));
