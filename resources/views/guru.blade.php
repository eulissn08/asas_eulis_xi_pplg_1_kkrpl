@extends('layouts.app')

@section('title', 'Data Guru')

@push('styles')
<style>
    .kepala { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; margin-bottom: 20px; }
    .avatar.gelap { background: #111; }
    .kepala p { color: var(--muted); }
    .cari {
        margin-left: auto; min-width: 240px; padding: 10px 14px; font: inherit;
        border: 2px solid var(--line); border-radius: 8px;
    }
    .cari:focus { outline: none; border-color: var(--teal-700); }

    table { width: 100%; border-collapse: collapse; }
    thead th { background: var(--teal-200); text-align: left; padding: 12px 16px; }
    tbody td { padding: 14px 16px; border-bottom: 1px solid var(--line); }
    tbody tr:hover { background: #f1f8f7; }
</style>
@endpush

@section('content')
<section class="halaman">
    <div class="kartu" style="flex: 1;">

        <div class="kepala">
            <div class="avatar gelap">
                <svg viewBox="0 0 24 24" fill="#fff"><circle cx="12" cy="8" r="4.5"/><path d="M3 21c0-5 4-8 9-8s9 3 9 8z"/></svg>
            </div>
            <div>
                <h1>Data Guru</h1>
                <p>{{ count($daftarGuru) }} guru pengajar di Jurusan PPLG</p>
            </div>
            <input type="search" id="cari" class="cari" placeholder="Cari nama atau mata pelajaran">
        </div>

        <table id="tabelGuru">
            <thead>
                <tr>
                    <th style="width: 80px;">No</th>
                    <th>Nama Guru</th>
                    <th>Mata Pelajaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarGuru as $guru)
                    <tr>
                        <td>{{ $loop->iteration }}.</td>
                        <td>{{ $guru['nama'] }}</td>
                        <td>{{ $guru['mapel'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</section>
@endsection

@push('scripts')
<script>
    const kolomCari = document.getElementById('cari');
    const baris = document.querySelectorAll('#tabelGuru tbody tr');

    kolomCari.addEventListener('input', () => {
        const kata = kolomCari.value.toLowerCase().trim();
        baris.forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(kata) ? '' : 'none';
        });
    });
</script>
@endpush