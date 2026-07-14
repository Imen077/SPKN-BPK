@extends('layouts.app')

@section('title', 'Komite SPKN — Standar yang jelas, pemeriksaan yang tepercaya.')

@section('content')
<section class="hero py-5">
    <div class="container">
        <div class="row align-items-center gy-5">
            {{-- Left column: copy --}}
            <div class="col-lg-6">
                <span class="badge-eyebrow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 4H20V20H4V4Z" stroke="#2E7D6B" stroke-width="2"/>
                        <path d="M8 9H16M8 13H16M8 17H12" stroke="#2E7D6B" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    BADAN PEMERIKSA KEUANGAN RI
                </span>

                <h1 class="hero-title">Standar yang jelas, pemeriksaan yang tepercaya.</h1>

                <p class="hero-lead">
                    Komite SPKN menjaga mutu Standar Pemeriksaan Keuangan Negara agar tetap relevan, akuntabel, dan mudah diikuti oleh setiap pemeriksa di lapangan.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="#kenalan" class="btn btn-spkn-primary">
                        Kenalan dengan Komite <span aria-hidden="true">→</span>
                    </a>
                    <a href="#forum" class="btn btn-spkn-outline">Buka Forum</a>
                </div>

                <div class="row row-cols-3 g-3 stat-row">
                    @foreach ($stats as $stat)
                        <div class="col">
                            <div class="stat-box">
                                <div class="stat-value">{{ $stat['value'] }}</div>
                                <div class="stat-label">{{ $stat['label'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right column: hero visual --}}
            <div class="col-lg-6">
                <div class="hero-visual-wrap">
                    <div class="hero-card">
                        <div class="hero-card-accent"></div>

                        <div class="hero-emblem">
                            <svg width="46" height="46" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="24" cy="24" r="24" fill="#D9A441"/>
                                <path d="M24 10L34 16V26C34 33 30 38 24 40C18 38 14 33 14 26V16L24 10Z" fill="#1B3B6F"/>
                            </svg>
                        </div>

                        <div class="hero-card-body">
                            <h2 class="hero-card-title">SPKN</h2>
                            <p class="hero-card-subtitle">
                                Standar<br>Pemeriksaan<br>Keuangan Negara
                            </p>
                            <p class="hero-card-footnote">
                                Peraturan Badan Pemeriksa Keuangan<br>
                                Republik Indonesia Nomor XX Tahun 2023
                            </p>
                        </div>

                        <div class="hero-card-bar"></div>
                    </div>

                    <div class="hero-floating-card">
                        <div class="progress-ring" style="--progress: {{ round(($revision['progress'] / $revision['total']) * 100) }}">
                            <span>{{ $revision['progress'] }}/{{ $revision['total'] }}</span>
                        </div>
                        <div>
                            <p class="floating-card-title mb-1">{{ $revision['title'] }}</p>
                            <p class="floating-card-desc mb-0">{{ $revision['description'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection