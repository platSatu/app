@extends('layouts.be')
@section('content')
    @include('admin.package.component.index')
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover" id="customerList">
                                <thead>
                                    <tr>
                                        <th class="wd-30">
                                            <div class="custom-control custom-checkbox ms-1">
                                                <input type="checkbox" class="custom-control-input" id="checkAll">
                                                <label class="custom-control-label" for="checkAll"></label>
                                            </div>
                                        </th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($packages as $package)
                                        <tr class="single-item">
                                            <td>
                                                <div class="custom-control custom-checkbox ms-1">
                                                    <input type="checkbox" class="custom-control-input checkbox"
                                                        id="checkBox_{{ $package->id }}">
                                                    <label class="custom-control-label"
                                                        for="checkBox_{{ $package->id }}"></label>
                                                </div>
                                            </td>

                                            <td>{{ $package->name }}</td>
                                            <td>
                                                @if ($package->status == 'active')
                                                    <span class="badge bg-success">Active</span>
                                                @elseif ($package->status == 'inactive')
                                                    <span class="badge bg-warning">Inactive</span>
                                                @elseif ($package->status == 'declined')
                                                    <span class="badge bg-danger">Declined</span>
                                                @else
                                                    <span class="badge bg-secondary">Unknown</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="hstack gap-2 justify-content-end">
                                                    <a href="{{ route('admin.package.edit', $package->id) }}"
                                                        class="avatar-text avatar-md">
                                                        <i class="feather feather-edit-3"></i>
                                                    </a>
                                                    <form action="{{ route('admin.package.destroy', $package->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin hapus kategori ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-link p-0">
                                                            <i class="feather feather-trash-2 text-danger"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
