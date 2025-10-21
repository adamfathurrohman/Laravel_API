@extends('layouts.app')

@section('content')
<div class="opd-page min-vh-100 py-4">
  <div class="container">
    <!-- Hero / Heading -->
    <div class="hero card border-0 mb-4 overflow-hidden rounded-4 shadow-sm">
      <div class="hero-bg"></div>
      <div class="card-body d-flex align-items-center justify-content-between position-relative">
        <div class="d-flex align-items-center gap-3">
          <div class="hero-badge rounded-circle d-flex align-items-center justify-content-center shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white"><path d="M3 22h18"/><path d="M6 18V6h4v12"/><path d="M14 18V2h4v16"/></svg>
          </div>
          <div>
            <h2 class="text-white mb-1 fw-semibold">Daftar OPD</h2>
            <p class="text-white-50 mb-0">Organisasi Perangkat Daerah</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Card -->
    <div class="glass-card card border-0 rounded-4 shadow-lg animate-fade-in">
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-striped align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 6%;">No</th>
                <th class="text-center" style="width: 12%;">Kode</th>
                <th style="width: 49%;">Unit Kerja</th>
                <th style="width: 18%;">Singkatan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($opds as $opd)
                <tr class="animate-row" style="animation-delay: {{ number_format(0.02 * $loop->iteration, 2) }}s;">
                  <td class="text-center text-muted fw-semibold">{{ ($opds->currentPage() - 1) * $opds->perPage() + $loop->iteration }}</td>
                  <td class="text-center">
                    <span class="badge rounded-pill px-3 py-2 bg-gradient-red shadow-sm">{{ $opd->kode }}</span>
                  </td>
                  <td>
                    <span class="fw-semibold text-dark">{{ $opd->unker }}</span>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2">{{ $opd->singkatan }}</span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center py-5 text-muted">Belum ada data OPD.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if(method_exists($opds, 'hasPages') ? $opds->hasPages() : true)
        <nav aria-label="Navigasi halaman OPD" class="border-top">
          <ul class="pagination fancy-pagination justify-content-center my-3">
            <li class="page-item @if($opds->onFirstPage()) disabled @endif">
              <a class="page-link" href="{{ $opds->previousPageUrl() }}" aria-label="Sebelumnya">
                <span aria-hidden="true">&laquo;</span>
              </a>
            </li>

            @for ($i = 1; $i <= $opds->lastPage(); $i++)
              <li class="page-item @if($opds->currentPage() == $i) active @endif">
                <a class="page-link" href="{{ $opds->url($i) }}">{{ $i }}</a>
              </li>
            @endfor

            <li class="page-item @if($opds->currentPage() == $opds->lastPage()) disabled @endif">
              <a class="page-link" href="{{ $opds->nextPageUrl() }}" aria-label="Berikutnya">
                <span aria-hidden="true">&raquo;</span>
              </a>
            </li>
          </ul>
        </nav>
        @endif
      </div>
    </div>
  </div>
</div>

<style>
  :root {
    --red: #dc2626;
    --orange: #ea580c;
    --bg1: #fff5f0;
    --bg2: #fffaf5;
  }

  /* Page background */
  .opd-page {
    background: linear-gradient(to bottom right, var(--bg1), var(--bg2));
  }

  /* Hero */
  .hero {
    position: relative;
  }
  .hero-bg {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, var(--red) 0%, var(--orange) 100%);
  }
  .hero .card-body {
    min-height: 96px;
  }
  .hero-badge {
    width: 48px; height: 48px;
    background: rgba(255, 255, 255, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(2px);
  }

  /* Content card */
  .glass-card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(8px);
  }
  .table > :not(caption) > * > * { background-color: transparent; }
  thead.table-light th { position: sticky; top: 0; z-index: 1; }

  .bg-gradient-red {
    background: linear-gradient(135deg, var(--red), var(--orange));
    color: #fff;
  }

  /* Animations */
  .animate-fade-in { animation: fadeIn 600ms ease-out; }
  .animate-row { opacity: 0; animation: fadeUp 500ms ease-out forwards; }

  @keyframes fadeUp {
    0% { opacity: 0; transform: translateY(6px); }
    100% { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeIn { 0% { opacity: 0; } 100% { opacity: 1; } }

  /* Table hover effects */
  .table tbody tr { transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease; }
  .table tbody tr:hover { transform: translateY(-1px); }

  /* Pagination */
  .fancy-pagination .page-link {
    border: none;
    margin: 0 .25rem;
    border-radius: 999px;
    padding: .5rem .9rem;
    color: #dc3e1a;
    background: rgba(255, 255, 255, .7);
    box-shadow: 0 1px 2px rgba(0,0,0,.06), 0 2px 8px rgba(0,0,0,.05);
    transition: background .2s ease, color .2s ease, transform .15s ease;
  }
  .fancy-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--red), var(--orange));
    color: #fff;
    box-shadow: 0 8px 24px rgba(220, 38, 38, .25);
  }
  .fancy-pagination .page-item:not(.active) .page-link:hover {
    background: #fff;
    transform: translateY(-1px);
  }
  .fancy-pagination .page-item.disabled .page-link { opacity: .5; pointer-events: none; }
</style>
@endsection
