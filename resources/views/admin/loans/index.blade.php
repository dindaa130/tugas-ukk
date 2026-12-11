@extends('layouts.app')
@section('content')
{{-- Admin melihat jatuh tempo dan denda, lalu mengonfirmasi pembayaran tunai saat mencatat pengembalian. --}}
<style>
.print-toolbar { display:flex; justify-content:flex-end; margin-bottom:16px; }
.print-meta { display:none; }
@media print {
	@page { margin:14mm; }
	body { color:#000!important; background:#fff!important; }
	.sidebar, .notice, .print-toolbar, .no-print { display:none!important; }
	.print-meta { display:block!important; margin:-8px 0 14px; color:#555; font:10pt Arial,sans-serif; }
	.app-layout.authenticated { display:block!important; min-height:0!important; }
	.app-layout.authenticated main { padding:0!important; background:#fff!important; }
	.app-layout.authenticated .app-content { max-width:none!important; margin:0!important; }
	h1 { margin-bottom:6px; font-size:24pt!important; }
	.table-wrap { overflow:visible!important; }
	.table { border:1px solid #777; font-size:9pt!important; }
	.table th, .table td { padding:7px; border:1px solid #999; }
	tr { break-inside:avoid; }
}
</style>
<div class="print-toolbar">
	<button type="button" class="button" onclick="window.print()">Cetak data</button>
</div>
<h1>Data peminjaman</h1>
<p class="muted">Admin dapat melihat peminjaman, batas kembali, dan mencatat denda tunai.</p>
<p class="print-meta">Dicetak {{ now()->format('d M Y H:i') }}</p>
<div class="table-wrap">
<table class="table">
<thead><tr><th>Peminjam</th><th>Buku</th><th>Dipinjam</th><th>Batas kembali</th><th>Denda</th><th>Status</th><th class="no-print">Aksi</th></tr></thead>
<tbody>
@forelse($loans as $loan)
<tr>
<td>{{ $loan->borrower_name ?: $loan->user?->name }}</td>
<td>{{ $loan->book->title }}</td>
<td>{{ $loan->borrowed_at->format('d M Y') }}</td>
<td>{{ $loan->due_date?->format('d M Y') ?? $loan->borrowed_at->copy()->addDays(\App\Models\Loan::LOAN_PERIOD_DAYS)->format('d M Y') }}</td>
<td>
@if ($loan->status === 'borrowed' && $loan->isOverdue())
{{-- Denda aktif dihitung dari tanggal jatuh tempo; belum menjadi catatan lunas sampai admin mengonfirmasi. --}}
Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }} (belum dibayar)
@elseif ($loan->status === 'returned' && $loan->fine_amount > 0)
Rp {{ number_format($loan->fine_amount, 0, ',', '.') }} ({{ $loan->fine_paid_at ? 'tunai' : 'belum lunas' }})
@else
-
@endif
</td>
<td>{{ $loan->status === 'borrowed' ? 'Dipinjam' : 'Dikembalikan' }}</td>
<td class="no-print">
@if($loan->status === 'borrowed')
@if($loan->isOverdue())
<form method="post" action="{{ route('loans.return', $loan) }}">
@csrf @method('PATCH')
<strong>Rp {{ number_format($loan->calculateFine(), 0, ',', '.') }}</strong><br>
<label><input type="checkbox" name="cash_received" value="1" required> Denda tunai diterima</label><br><br>
<button type="submit">Tandai kembali &amp; lunasi denda</button>
</form>
@else
<form method="post" action="{{ route('loans.return', $loan) }}">
@csrf @method('PATCH')
<button type="submit">Tandai kembali</button>
</form>
@endif
@else
{{ $loan->returned_at?->format('d M Y') }}
@endif
</td>
</tr>
@empty
<tr><td colspan="7">Belum ada data peminjaman.</td></tr>
@endforelse
</tbody>
</table>
</div>
@endsection