@extends('layouts.be')
@section('content')
    {{-- Opsional: jika punya komponen notifikasi atau heading --}}
    @include('admin.user_voucher.component.index')

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="voucherList">
                                <thead>
                                    <tr>
                                        <th class="wd-30">
                                            <div class="custom-control custom-checkbox ms-1">
                                                <input type="checkbox" class="custom-control-input" id="checkAll">
                                                <label class="custom-control-label" for="checkAll"></label>
                                            </div>
                                        </th>
                                        <th>User</th>
                                        <th>Paket</th>
                                        <th>Kode Voucher</th>
                                        <th>Status</th>
                                        <th>Valid From</th>
                                        <th>Valid Until</th>
                                        <th>Used At</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($userVouchers as $voucher)
                                        <tr>
                                            <td>
                                                <div class="custom-control custom-checkbox ms-1">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="checkBox_{{ $voucher->id }}">
                                                    <label class="custom-control-label"
                                                        for="checkBox_{{ $voucher->id }}"></label>
                                                </div>
                                            </td>
                                            <td>{{ $voucher->user?->name ?? '—' }}</td>
                                            <td>{{ $voucher->package?->name ?? '—' }}</td>
                                            <td>{{ $voucher->voucher_code }}</td>
                                            <td>
                                                @if ($voucher->status == 'active')
                                                    <span class="badge bg-warning">Active</span>
                                                @elseif ($voucher->status == 'inactive')
                                                    <span class="badge bg-danger">Inactive</span>
                                                @else
                                                    <span class="badge bg-success">Digunakan</span>
                                                @endif
                                            </td>
                                            <td>{{ $voucher->valid_from?->format('Y-m-d') ?? '—' }}</td>
                                            <td>{{ $voucher->valid_until?->format('Y-m-d') ?? '—' }}</td>
                                            <td>{{ $voucher->used_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                            <td>
                                                <div class="d-flex justify-content-end gap-2">
                                                    {{-- Edit --}}
                                                    <a href="{{ route('admin.user_voucher.edit', $voucher->id) }}"
                                                        class="btn btn-sm btn-primary" title="Edit Voucher">
                                                        <i class="feather feather-edit-3"></i>
                                                    </a>

                                                    {{-- Delete --}}
                                                    <form action="{{ route('admin.user_voucher.destroy', $voucher->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin hapus voucher ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                            title="Hapus Voucher">
                                                            <i class="feather feather-trash-2"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">Belum ada voucher.</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
