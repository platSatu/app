@extends('layouts.be') {{-- Atau sesuaikan dengan layout frontendmu --}}
@section('content')

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">
            <h5 class="mb-4">Riwayat Voucher Saya</h5>

            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Kode Voucher</th>
                                    <th>Paket</th>
                                    <th>Status</th>
                                    <th>Valid From</th>
                                    <th>Valid Until</th>
                                    <th>Used At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($vouchers as $voucher)
                                    <tr>
                                        <td>{{ $voucher->voucher_code }}</td>
                                        <td>{{ $voucher->package?->name ?? '—' }}</td>
                                        <td>
                                            @if ($voucher->status === 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif ($voucher->status === 'inactive')
                                                <span class="badge bg-secondary">Inactive</span>
                                            @else
                                                <span class="badge bg-warning">Unknown</span>
                                            @endif
                                        </td>
                                        <td>{{ $voucher->valid_from?->format('Y-m-d') ?? '—' }}</td>
                                        <td>{{ $voucher->valid_until?->format('Y-m-d') ?? '—' }}</td>
                                        <td>{{ $voucher->used_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada voucher digunakan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="p-3">
                        {{ $vouchers->links() }} {{-- Pagination --}}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
