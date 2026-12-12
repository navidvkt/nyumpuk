<?php

/*
|--------------------------------------------------------------------------
| Titik masuk serverless (Vercel)
|--------------------------------------------------------------------------
|
| Vercel hanya menjalankan berkas PHP di dalam direktori "api". Berkas ini
| meneruskan setiap permintaan ke front controller Laravel biasa
| (public/index.php), sehingga aplikasi berjalan tanpa mengubah kode.
|
*/

require __DIR__.'/../public/index.php';
