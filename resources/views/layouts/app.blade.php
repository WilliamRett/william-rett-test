<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>{{ $title ?? config('app.name','Catálogo') }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Bootstrap 5 + Icons --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  @livewireStyles
  <style>
    :root {
      --card-radius: 14px;
    }
    body { background: #f7f8fa; }
    .page-title { font-weight: 700; letter-spacing:.2px; }
    .muted { color: var(--bs-secondary-color); }

    .search-pill .form-control { border-radius: 999px; padding-left: 2.5rem; }
    .search-pill .bi-search { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color:#707987; }

    .chip { border-radius: 999px; padding: .25rem .6rem; background:#eef3ff; border:1px solid #dfe8ff; font-size:.85rem; }
    .chip .bi-x { cursor:pointer; margin-left:.35rem; }

    .filter-panel { border:1px solid var(--bs-border-color); border-radius:12px; background:#fff; }
    .filter-header { display:flex; justify-content:space-between; align-items:center; padding:.85rem .95rem; font-weight:600; }
    .filter-body { padding: .5rem .95rem 1rem; }
    .filter-scroll { max-height: 270px; overflow:auto; }

    .product-card { border-radius: var(--card-radius); box-shadow: 0 2px 10px rgba(16,24,40,.04); border:1px solid #e8eaef; }
    .product-card img { border-radius: 10px; object-fit: cover; width:100%; height:168px; }
    .badge-soft { background:#f8fafc; border:1px solid #e6e9f0; color:#4b5563; }
    .card-hover:hover { transform: translateY(-2px); transition: .15s ease; box-shadow:0 6px 20px rgba(16,24,40,.08); }

    .pagination { margin-bottom:0; }
  </style>
</head>
<body>
  <div class="container py-4">
    {{ $slot }}
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @livewireScripts
</body>
</html>
