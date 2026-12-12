/*
  ui.js = perilaku kecil yang dipakai di seluruh halaman Nyumpuk.

  Ditulis tanpa dependensi (tanpa jQuery/Alpine) supaya tetap jalan di
  halaman tamu (login/register) maupun di halaman aplikasi (Livewire).

  Isi:
  1) Tombol lihat/sembunyikan kata sandi.
  2) Pencegahan klik ganda pada form biasa (non Livewire).
*/
(function () {
  'use strict';

  // 1) Lihat / sembunyikan kata sandi.
  //    Tombol memakai atribut data-password-toggle="#idInput".
  document.addEventListener('click', function (event) {
    var toggle = event.target.closest('[data-password-toggle]');
    if (!toggle) {
      return;
    }

    var input = document.querySelector(toggle.getAttribute('data-password-toggle'));
    if (!input) {
      return;
    }

    var willShow = input.type === 'password';
    input.type = willShow ? 'text' : 'password';
    toggle.classList.toggle('is-on', willShow);
    toggle.setAttribute('aria-pressed', willShow ? 'true' : 'false');
    toggle.setAttribute('aria-label', willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
  });

  // 2) Cegah kirim ganda pada form biasa (form Livewire diabaikan).
  document.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form || form.hasAttribute('data-no-lock')) {
      return;
    }
    if (form.closest('[wire\\:id]')) {
      return; // Livewire punya penjagaan sendiri.
    }

    var button = form.querySelector('button[type="submit"]');
    if (!button) {
      return;
    }

    button.classList.add('is-loading');
    button.disabled = true;

    // Jaring pengaman: aktifkan lagi setelah beberapa detik bila halaman
    // tidak berpindah (mis. validasi gagal dan kembali ke halaman ini).
    window.setTimeout(function () {
      button.disabled = false;
      button.classList.remove('is-loading');
    }, 8000);
  });
})();
