<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="Portofolio Proyek Kontraktor" />
        <title>Kontraktor - Portofolio Proyek</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('template-publik/assets/favicon.ico') }}" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <link href="{{ asset('template-publik/css/styles.css') }}" rel="stylesheet" />
    </head>
    <body class="d-flex flex-column h-100">
        <main class="flex-shrink-0">

            {{-- Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <div class="container px-5">
                    <a class="navbar-brand" href="{{ route('publik.index') }}">Kontraktor</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                            <li class="nav-item"><a class="nav-link active" href="{{ route('publik.index') }}">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="#portfolio">Portofolio</a></li>
                            <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                        </ul>
                    </div>
                </div>
            </nav>

            {{-- Hero Header --}}
            <header class="bg-dark py-5">
                <div class="container px-5">
                    <div class="row gx-5 align-items-center justify-content-center">
                        <div class="col-lg-8 col-xl-7 col-xxl-6">
                            <div class="my-5 text-center text-xl-start">
                                <h1 class="display-5 fw-bolder text-white mb-2">Portofolio Proyek Kami</h1>
                                <p class="lead fw-normal text-white-50 mb-4">
                                    Kami mengerjakan berbagai proyek konstruksi dengan standar tinggi dan hasil terbaik
                                    untuk kepuasan pelanggan.
                                </p>
                                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center justify-content-xl-start">
                                    <a class="btn btn-primary btn-lg px-4 me-sm-3" href="#portfolio">Lihat Proyek</a>
                                    <a class="btn btn-outline-light btn-lg px-4" href="#kontak">Hubungi Kami</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-xxl-6 d-none d-xl-block text-center">
                            <img class="img-fluid rounded-3 my-5"
                                 src="https://dummyimage.com/600x400/343a40/6c757d"
                                 alt="Kontraktor" />
                        </div>
                    </div>
                </div>
            </header>

            {{-- Portfolio Section --}}
            <section class="py-5" id="portfolio">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6">
                            <div class="text-center mb-5">
                                <h2 class="fw-bolder">Portofolio Proyek</h2>
                                <p class="lead fw-normal text-muted">
                                    Berikut adalah daftar proyek yang telah kami kerjakan.
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($portfolios->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-folder2-open fs-1 text-muted"></i>
                            <p class="text-muted mt-3">Belum ada proyek yang ditampilkan.</p>
                        </div>
                    @else
                        <div class="row gx-5 row-cols-1 row-cols-sm-2 row-cols-xl-3">
                            @foreach($portfolios as $item)
                            <div class="col mb-5">
                                <div class="card h-100 shadow border-0">
                                    @if($item->foto)
                                        <img class="card-img-top"
                                             src="{{ asset('storage/' . $item->foto) }}"
                                             alt="{{ $item->nama_proyek }}"
                                             style="height:200px; object-fit:cover;">
                                    @else
                                        <img class="card-img-top"
                                             src="https://dummyimage.com/600x350/ced4da/6c757d"
                                             alt="no image"
                                             style="height:200px; object-fit:cover;">
                                    @endif
                                    <div class="card-body p-4">
                                        <div class="badge bg-primary bg-gradient rounded-pill mb-2">Proyek</div>
                                        <h5 class="card-title mb-3">{{ $item->nama_proyek }}</h5>
                                        <p class="card-text mb-0 text-muted">{{ Str::limit($item->deskripsi, 120) }}</p>
                                    </div>
                                    <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                                        <div class="text-muted small">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            {{ $item->created_at->format('d M Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>

            {{-- Kontak Section --}}
            <section class="py-5 bg-light" id="kontak">
                <div class="container px-5 my-5">
                    <div class="row gx-5 justify-content-center">
                        <div class="col-lg-8 col-xl-6 text-center">
                            <h2 class="fw-bolder mb-3">Hubungi Kami</h2>
                            <p class="lead fw-normal text-muted mb-4">
                                Tertarik bekerja sama? Jangan ragu untuk menghubungi kami.
                            </p>
                            <div class="d-flex justify-content-center gap-4 flex-wrap">
                                <div class="text-center">
                                    <i class="bi bi-telephone-fill fs-3 text-primary"></i>
                                    <p class="mt-1 mb-0">+62 812-3456-7890</p>
                                </div>
                                <div class="text-center">
                                    <i class="bi bi-envelope-fill fs-3 text-primary"></i>
                                    <p class="mt-1 mb-0">info@kontraktor.com</p>
                                </div>
                                <div class="text-center">
                                    <i class="bi bi-geo-alt-fill fs-3 text-primary"></i>
                                    <p class="mt-1 mb-0">Surabaya, Jawa Timur</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

        </main>

        {{-- Footer --}}
        <footer class="bg-dark py-4 mt-auto">
            <div class="container px-5">
                <div class="row align-items-center justify-content-between flex-column flex-sm-row">
                    <div class="col-auto">
                        <div class="small m-0 text-white">Copyright &copy; Kontraktor {{ date('Y') }}</div>
                    </div>
                    <div class="col-auto">
                        <a class="link-light small" href="{{ route('admin.portfolio.index') }}">Admin</a>
                    </div>
                </div>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{ asset('template-publik/js/scripts.js') }}"></script>
    </body>
</html>
