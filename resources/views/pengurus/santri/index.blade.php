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
        --gold:      #d4a017;
        --gold-light:#fef3c7;
        --red-500:   #ef4444;
        --red-100:   #fee2e2;
        --amber-500: #f59e0b;
        --amber-100: #fef3c7;
        --sky-500:   #0ea5e9;
        --sky-100:   #e0f2fe;
        --white:     #ffffff;
        --gray-50:   #f8fafc;
        --gray-200:  #e2e8f0;
        --gray-400:  #94a3b8;
        --gray-600:  #475569;
        --gray-900:  #0f172a;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--green-50);
        color: var(--gray-900);
        min-height: 100vh;
    }

    .page-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        padding: 2.5rem 1.5rem 4rem;
    }

    /* ── Header ── */
    .page-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .page-title-group {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .page-icon {
        width: 52px;
        height: 52px;
        background: linear-gradient(135deg, var(--green-600), var(--green-800));
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(22,163,74,.35);
        flex-shrink: 0;
    }

    .page-icon svg { width: 26px; height: 26px; color: white; }

    .page-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--green-900);
        letter-spacing: -0.03em;
        line-height: 1.1;
    }

    .page-subtitle {
        font-size: 0.8rem;
        color: var(--green-700);
        font-weight: 500;
        margin-top: 2px;
        font-family: 'DM Mono', monospace;
    }

    .btn-tambah {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background: linear-gradient(135deg, var(--green-600), var(--green-700));
        color: white;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-weight: 700;
        font-size: 0.88rem;
        padding: 0.6rem 1.3rem;
        border-radius: 10px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(22,163,74,.3);
        transition: all .18s ease;
        white-space: nowrap;
    }
    .btn-tambah:hover {
        background: linear-gradient(135deg, var(--green-700), var(--green-800));
        box-shadow: 0 4px 16px rgba(22,163,74,.4);
        transform: translateY(-1px);
        color: white;
        text-decoration: none;
    }

    /* ── Stats strip ── */
    .stats-strip {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1 1 140px;
        background: white;
        border: 1.5px solid var(--green-200);
        border-radius: 14px;
        padding: 1rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .stat-dot {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-dot.green  { background: var(--green-100); color: var(--green-700); }
    .stat-dot.amber  { background: var(--amber-100); color: var(--amber-500); }
    .stat-dot.sky    { background: var(--sky-100);   color: var(--sky-500);   }
    .stat-dot svg    { width: 18px; height: 18px; }

    .stat-value {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--green-900);
        line-height: 1;
        font-family: 'DM Mono', monospace;
    }

    .stat-label {
        font-size: 0.72rem;
        color: var(--gray-400);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin-top: 2px;
    }

    /* ── Search bar ── */
    .search-wrap {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .search-wrap svg {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        width: 17px;
        height: 17px;
        color: var(--green-500);
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        padding: 0.72rem 1rem 0.72rem 2.7rem;
        border: 1.5px solid var(--green-200);
        border-radius: 10px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.9rem;
        background: white;
        color: var(--gray-900);
        transition: border-color .18s, box-shadow .18s;
        outline: none;
    }
    .search-input:focus {
        border-color: var(--green-500);
        box-shadow: 0 0 0 3px rgba(34,197,94,.15);
    }
    .search-input::placeholder { color: var(--gray-400); }

    /* ── Alert ── */
    .alert-success-custom {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        background: var(--green-100);
        border: 1.5px solid var(--green-300);
        border-radius: 10px;
        padding: 0.75rem 1.1rem;
        margin-bottom: 1.5rem;
        font-size: 0.88rem;
        color: var(--green-800);
        font-weight: 600;
    }

    .alert-success-custom svg { width: 18px; height: 18px; flex-shrink: 0; color: var(--green-600); }

    /* ── Table card ── */
    .table-card {
        background: white;
        border-radius: 18px;
        border: 1.5px solid var(--green-200);
        overflow: hidden;
        box-shadow: 0 2px 20px rgba(22,163,74,.06);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background: linear-gradient(90deg, var(--green-800), var(--green-700));
    }

    thead th {
        padding: 0.9rem 1rem;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: var(--green-200);
        text-align: left;
        border: none;
    }

    thead th:first-child { padding-left: 1.4rem; }
    thead th:last-child  { text-align: center; }

    tbody tr {
        border-bottom: 1px solid var(--green-50);
        transition: background .14s;
    }

    tbody tr:last-child { border-bottom: none; }

    tbody tr:hover { background: var(--green-50); }

    tbody td {
        padding: 0.85rem 1rem;
        font-size: 0.88rem;
        color: var(--gray-600);
        border: none;
        vertical-align: middle;
    }

    tbody td:first-child {
        padding-left: 1.4rem;
        font-family: 'DM Mono', monospace;
        font-size: 0.78rem;
        color: var(--gray-400);
    }

    .nis-badge {
        display: inline-block;
        background: var(--green-100);
        color: var(--green-800);
        font-family: 'DM Mono', monospace;
        font-size: 0.78rem;
        font-weight: 500;
        padding: 0.2rem 0.55rem;
        border-radius: 6px;
    }

    .nama-cell {
        font-weight: 600;
        color: var(--green-900);
    }

    .jk-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.18rem 0.6rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
    }

    .jk-badge.l { background: var(--sky-100); color: var(--sky-500); }
    .jk-badge.p { background: #fce7f3; color: #db2777; }

    .halaqah-cell {
        font-size: 0.82rem;
        color: var(--green-700);
        font-weight: 500;
    }

    /* ── Action buttons ── */
    .aksi-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        flex-wrap: wrap;
    }

    .btn-aksi {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.32rem 0.7rem;
        border-radius: 7px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all .16s ease;
        white-space: nowrap;
    }

    .btn-aksi svg { width: 13px; height: 13px; }

    .btn-detail { background: var(--sky-100);   color: var(--sky-500); }
    .btn-detail:hover { background: var(--sky-500); color: white; text-decoration: none; }

    .btn-edit   { background: var(--amber-100); color: var(--amber-500); }
    .btn-edit:hover { background: var(--amber-500); color: white; text-decoration: none; }

    .btn-hapus  { background: var(--red-100);   color: var(--red-500); }
    .btn-hapus:hover { background: var(--red-500); color: white; }

    /* ── Empty state ── */
    .empty-state {
        padding: 3.5rem 1rem;
        text-align: center;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        background: var(--green-100);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        color: var(--green-400);
    }

    .empty-icon svg { width: 32px; height: 32px; }

    .empty-title { font-size: 1rem; font-weight: 700; color: var(--green-800); margin-bottom: .3rem; }
    .empty-desc  { font-size: 0.82rem; color: var(--gray-400); }

    /* ── Pagination ── */
    .pagination-wrap {
        padding: 1rem 1.2rem;
        border-top: 1px solid var(--green-100);
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap .pagination { margin: 0; }

    .pagination .page-item .page-link {
        border-color: var(--green-200);
        color: var(--green-700);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        border-radius: 8px;
        margin: 0 2px;
        padding: .35rem .65rem;
        transition: all .15s;
    }

    .pagination .page-item.active .page-link {
        background: var(--green-600);
        border-color: var(--green-600);
        color: white;
    }

    .pagination .page-item .page-link:hover {
        background: var(--green-100);
        border-color: var(--green-300);
        color: var(--green-800);
    }
</style>

<div class="page-wrapper">

    {{-- ── Header ── --}}
    <div class="page-header">
        <div class="page-title-group">
            <div class="page-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6 5.87a4 4 0 100-8 4 4 0 000 8zm6-10a3 3 0 100-6 3 3 0 000 6zM3 10a3 3 0 100-6 3 3 0 000 6z"/>
                </svg>
            </div>
            <div>
                <div class="page-title">Data Santri</div>
                <div class="page-subtitle">Manajemen data peserta halaqah</div>
            </div>
        </div>
    </div>

    {{-- ── Stats strip ── --}}
    <div class="stats-strip">
        <div class="stat-card">
            <div class="stat-dot green">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m0 0A4 4 0 1112 8a4 4 0 01-4 4"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $santri->total() }}</div>
                <div class="stat-label">Total Santri</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-dot sky">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $santri->where('jenis_kelamin','L')->count() }}</div>
                <div class="stat-label">Laki-laki</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-dot amber">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $santri->where('jenis_kelamin','P')->count() }}</div>
                <div class="stat-label">Perempuan</div>
            </div>
        </div>
    </div>

    {{-- ── Search ── --}}
    <form method="GET">
        <div class="search-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
            </svg>
            <input type="text" name="search" class="search-input"
                   placeholder="Cari nama santri..."
                   value="{{ request('search') }}">
        </div>
    </form>

    {{-- ── Alert ── --}}
    @if(session('success'))
        <div class="alert-success-custom">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Table ── --}}
    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>JK</th>
                    <th>Halaqah</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($santri as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="nis-badge">{{ $item->nis }}</span></td>
                    <td class="nama-cell">{{ $item->nama }}</td>
                    <td>
                        <span class="jk-badge {{ strtolower($item->jenis_kelamin) == 'l' ? 'l' : 'p' }}">
                            {{ $item->jenis_kelamin == 'L' ? '♂ Laki' : '♀ Prmpn' }}
                        </span>
                    </td>
                    <td class="halaqah-cell">{{ $item->halaqah->nama_halaqah ?? '—' }}</td>
                    <td>
                        <div class="aksi-group">
                            <a href="{{ route('pengurus.santri.show', $item->id) }}" class="btn-aksi btn-detail">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Detail
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6 5.87a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            </div>
                            <div class="empty-title">Belum ada data santri</div>
                            <div class="empty-desc">Tambahkan santri baru untuk mulai mengelola data halaqah</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($santri->hasPages())
            <div class="pagination-wrap">
                {{ $santri->links() }}
            </div>
        @endif
    </div>

</div>
@endsection