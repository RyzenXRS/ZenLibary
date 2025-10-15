<?php
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ZenLibrary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light min-h-screen">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-sticky">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/index.php">ZenLibrary</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
          <li class="nav-item"><a class="nav-link" href="/authors/index.php">Authors</a></li>
          <li class="nav-item"><a class="nav-link" href="/books/index.php">Books</a></li>
          <li class="nav-item"><a class="nav-link" href="/members/index.php">Members</a></li>
          <li class="nav-item">
            <form class="d-flex" role="search" action="/books/index.php" method="get">
              <input class="form-control form-control-sm search-input" type="search" name="q" placeholder="Cari buku..." aria-label="Search">
            </form>
          </li>
        </ul>
      </div>
    </div>
  </nav>