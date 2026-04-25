@extends('layouts.app')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap');

    :root {
        --green-950: #052e16;
        --green-900: #14532d;
        --green-800: #166534;
        --green-700: #15803d;
        --green-600: #16a34a;
        --green-500: #22c55e;
        --green-400: #4ade80;
        --green-300: #86efac;
        --green-200: #bbf7d0;
        --green-100: #dcfce7;
        --green-50:  #f0fdf4;
        --sky-500:   #0ea5e9;
        --sky-100:   #e0f2fe;
        --pink-500:  #ec4899;
        --pink-100:  #fce7f3;
        --gray-50:   #f8fafc;
        --gray-200:  #e2e8f0;
        --gray-400:  #94a3b8;
        --gray-600:  #475569;
        --gray-900:  #0f172a;
        --white:     #ffffff;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--green-50);
        color: var(--gray-900);
        min-height: 100vh;
    }

    .page-wrapper {
        max-width: 720px;
        margin: 0 auto;
        padding: 2.5rem 1.5rem 4rem;
    }

    /* ── Back link ── */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .82rem;
        font-weight: 600;
        color: var(--green-700);
        text-decoration: none;
        margin-bottom: 1.6rem;
        transition: color .15s;
    }
    .back-link:hover { color: var(--green-900); text-decoration: none; }
    .back-link svg { width: 15px; height: 15px; }

    /* ── Profile hero card ── */
    .hero-card {
        background: linear-gradient(135deg, var(--green-800) 0%, var(--green-600) 100%);
        border-radius: 20px;
        padding: 2rem 2rem 3.5rem;
        position: relative;
        overflow: hidden;
        margin-bottom: -2.5rem;
        box-shadow: 0 8px 32px rgba(22,163,74,.28);
    }

    .hero-card::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .hero-card::after {
        content: '';
        position: absolute;
        bottom: -20px; left: 30px;
        width: 110px; height: 110px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
    }

    .hero-inner {
        display: flex;
        align-items: center;
        gap: 1.3rem;
        position: relative;
        z-index: 1;
    }

    .avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: rgba(255,255,255,.18);
        border: 3px solid rgba(255,255,255,.35);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.8rem;
        font-weight: 800;
        color: white;
        text-transform: uppercase;
    }

    .hero-name {
        font-size: 1.45rem;
        font-weight: 800;
        color: white;
        letter-spacing: -.02em;
        line-height: 1.15;
    }

    .hero-nis {
        font-family: 'DM Mono', monospace;
        font-size: .8rem;
        color: var(--green-200);
        margin-top: .25rem;
    }

    .hero-jk {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        margin-top: .45rem;
        padding: .18rem .7rem;
        border-radius: 20px;
        font-size: .72rem;
        font-weight: 700;
    }
    .hero-jk.l { background: var(--sky-100);  color: var(--sky-500); }
    .hero-jk.p { background: var(--pink-100); color: var(--pink-500); }

    /* ── Detail card ── */
    .detail-card {
        background: white;
        border-radius: 18px;
        border: 1.5px solid var(--green-200);
        padding: 3.8rem 2rem 2rem;
        box-shadow: 0 2px 20px rgba(22,163,74,.06);
    }

    .section-label {
        font-size: .68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        color: var(--green-500);
        margin-bottom: 1rem;
        padding-bottom: .5rem;
        border-bottom: 1.5px dashed var(--green-100);
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 480px) {
        .info-grid { grid-template-columns: 1fr; }
    }

    .info-item {}

    .info-key {
        font-size: .7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: var(--gray-400);
        margin-bottom: .25rem;
    }

    .info-val {
        font-size: .95rem;
        font-weight: 600;
        color: var(--gray-900);
    }

    .info-val.mono {
        font-family: 'DM Mono', monospace;
        font-size: .85rem;
        background: var(--green-50);
        display: inline-block;
        padding: .15rem .5rem;
        border-radius: 6px;
        color: var(--green-800);
    }

    .info-val.muted {
        color: var(--gray-400);
        font-weight: 500;
        font-style: italic;
    }

    .info-val.halaqah {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        color: var(--green-700);
    }

    .info-val.halaqah svg { width: 14px; height: 14px; flex-shrink: 0; }

    .divider {
        height: 1.5px;
        background: var(--green-50);
        margin: 1.5rem 0;
        border: none;
    }

    /* ── Footer ── */
    .card-footer-actions {
        display: flex;
        justify-content: flex-end;
        gap: .6rem;
        margin-top: .5rem;
        flex-wrap: wrap;
    }

    .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .6rem 1.3rem;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
        background: var(--green-50);
        color: var(--green-700);
        border: 1.5px solid var(--green-200);
        transition: all .16s;
    }
    .btn-kembali:hover {
        background: var(--green-100);
        border-color: var(--green-300);
        color: var(--green-900);
        text-decoration: none;
    }
    .btn-kembali svg { width: 15px; height: 15px; }

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .6rem 1.3rem;
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
        background: linear-gradient(135deg, var(--green-600), var(--green-700));
        color: white;
        border: none;
        box-shadow: 0 2px 10px rgba(22,163,74,.25);
        transition: all .16s;
    }
    .btn-edit:hover {
        background: linear-gradient(135deg, var(--green-700), var(--green-800));
        box-shadow: 0 4px 14px rgba(22,163,74,.35);
        transform: translateY(-1px);
        color: white;
        text-decoration: none;
    }
    .btn-edit svg { width: 15px; height: 15px; }
</style>

<div class="page-wrapper">

    <a href="{{ route('pengurus.santri.index') }}" class="back-link">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali ke Daftar
    </a>

    {{-- Hero card --}}
    <div class="hero-card">
        <div class="hero-inner">
            <div class="avatar">
                {{ $santri->nama ? strtoupper(substr($santri->nama, 0, 1)) : '?' }}
            </div>
            <div class="hero-content">
                <div class="hero-title mono">
                    {{ $santri->nama }}
                </div>
                <span class="hero-subtitle">
                    {{ $santri->nis }}
                </span>
            </div>
        </div>
    </div>

    {{-- Detail card --}}
    <div class="detail-card">

        <div class="section-label">Informasi Pribadi</div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-key">NIS</div>
                <div class="info-val mono">{{ $santri->nis }}</div>
            </div>
            <div class="info-item">
                <div class="info-key">Jenis Kelamin</div>
                <div class="info-val">{{ $santri->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            </div>
            <div class="info-item">
                <div class="info-key">Nama Lengkap</div>
                <div class="info-val">{{ $santri->nama }}</div>
            </div>
            <div class="info-item">
                <div class="info-key">Tanggal Lahir</div>
                <div class="info-val">
                    @if($santri->tanggal_lahir)
                        {{ \Carbon\Carbon::parse($santri->tanggal_lahir)->translatedFormat('d F Y') }}
                    @else
                        <span class="muted">—</span>
                    @endif
                </div>
            </div>
        </div>

        <hr class="divider">

        <div class="section-label">Informasi Halaqah & Orang Tua</div>

        <div class="info-grid">
            <div class="info-item">
                <div class="info-key">Halaqah</div>
                <div class="info-val">
                    {{ $santri->halaqah->nama }}
                </div>
            </div>
            <div class="info-item">
                <div class="info-key">Orang Tua</div>
                <div class="info-val">
                    {{ $santri->orangTua->nama }}
                </div>
            </div>
        </div>

    </div>



</div>
@endsection