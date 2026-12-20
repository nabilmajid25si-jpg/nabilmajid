@extends('layouts.guest.app')

@section('title', 'Produk')

@section('content')
  @include('guest.partials.page-title', [
      'title' => 'Produk',
      'subtitle' => 'Katalog produk aktif beserta galeri gambarnya',
      'crumbs' => ['Produk' => null],
  ])

  <section class="section">
    <div class="container">
      <div class="row gy-4">
        @forelse ($products as $product)
          <div class="col-md-6 col-lg-4">
            <article class="card h-100 border-0 shadow-sm">

              {{-- Galeri: carousel kalau gambar > 1, gambar tunggal kalau 1, placeholder kalau 0 --}}
              @if ($product->images->count() > 1)
                <div id="carousel-{{ $product->product_id }}" class="carousel slide" data-bs-ride="false">
                  <div class="carousel-inner">
                    @foreach ($product->images as $image)
                      <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ $image->url }}" class="d-block w-100" style="height:220px;object-fit:cover;" alt="{{ $product->name }} {{ $loop->iteration }}">
                      </div>
                    @endforeach
                  </div>
                  <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $product->product_id }}" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span><span class="visually-hidden">Sebelumnya</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $product->product_id }}" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span><span class="visually-hidden">Berikutnya</span>
                  </button>
                </div>
              @elseif ($product->images->count() === 1)
                <img src="{{ $product->images->first()->url }}" class="w-100" style="height:220px;object-fit:cover;" alt="{{ $product->name }}">
              @else
                <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:220px;">
                  <i class="bi bi-image fs-1"></i>
                </div>
              @endif

              <div class="card-body">
                <span class="badge bg-primary mb-2">{{ $product->category }}</span>
                <h5 class="card-title mb-1">{{ $product->name }}</h5>
                <p class="text-muted small mb-2">SKU: {{ $product->sku }}</p>
                <div class="d-flex justify-content-between">
                  <strong>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</strong>
                  <span class="text-muted small">Stok {{ $product->stock }}</span>
                </div>
              </div>
            </article>
          </div>
        @empty
          <div class="col-12"><div class="alert alert-info mb-0">Belum ada produk aktif.</div></div>
        @endforelse
      </div>

      <div class="mt-4">{{ $products->links() }}</div>
    </div>
  </section>
@endsection
