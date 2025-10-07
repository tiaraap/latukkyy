<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMKN 4 Tasikmalaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <style>
.baner{
    background: url("https://web-sekolah-tawny.vercel.app/_nuxt/utama.R-YRPjFW.png") no-repeat center center;
    background-size: cover;
    padding-top:20%;
    padding-bottom:20%;
    color:white;
}
.sambutan{
    background-color: #6c757d;
    padding:20px;
}
  </style>

  <body>
    {{-- navbar --}}
    <nav class="navbar navbar-expand-lg bg-body-secondary sticky-top">
  <div class="container-fluid">
    <img src="https://upload.wikimedia.org/wikipedia/id/9/9e/Logo_SMK_Negeri_4_Tasikmalaya.png" width="45px" height="50px">
    <a class="navbar-brand" href="/">SMKN 4 Tasikmalaya</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="/profil">Profil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="/ekstrakulikuler">Ekstrakulikuler</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="/galeri">Galeri</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
    {{-- tutup navbar --}}