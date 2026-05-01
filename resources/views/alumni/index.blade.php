@extends('layouts.app')
@section('title', 'Data Alumni')
@section('page-title', 'Data Alumni')
@section('content')
<div class="card-custom">
    <form method="GET" style="display:flex; gap:10px; margin-bottom:20px; flex-wrap:wrap;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIM..." class="form-control" style="flex:1; min-width:200px;">
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5f9;">
                    <th style="padding:12px; text-align:left; font-size:13px;">#</th>
                    <th style="padding:12px; text-align:left; font-size:13px;">Nama</th>
                    <th style="padding:12px; text-align:left; font-size:13px;">NIM</th>
                    <th style="padding:12px; text-align:left; font-size:13px;">Email</th>
                    <th style="padding:12px; text-align:left; font-size:13px;">Tahun Lulus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($alumni as $i => $a)
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <td style="padding:12px; font-size:13px;">{{ $alumni->firstItem() + $i }}</td>
                    <td style="padding:12px; font-size:13px;">{{ $a->nama_lengkap }}</td>
                    <td style="padding:12px; font-size:13px;">{{ $a->nim }}</td>
                    <td style="padding:12px; font-size:13px;">{{ $a->user->email }}</td>
                    <td style="padding:12px; font-size:13px;">{{ $a->tahun_lulus ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding:30px; text-align:center; color:#64748b;">Belum ada data alumni</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:20px;">{{ $alumni->links() }}</div>
</div>
@endsection