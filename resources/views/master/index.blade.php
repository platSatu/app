@extends('layouts.be')
@section('content')
    @include('admin.roles.component.index')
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
                                            <div class="btn-group mb-1">
                                                <div class="custom-control custom-checkbox ms-1">
                                                    <input type="checkbox" class="custom-control-input"
                                                        id="checkAllCustomer">
                                                    <label class="custom-control-label" for="checkAllCustomer"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th>Customer</th>
                                        <th>Email</th>
                                        <th>Group</th>
                                        <th>Phone</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="single-item">
                                        <td>
                                            <div class="item-checkbox ms-1">
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input checkbox"
                                                        id="checkBox_1">
                                                    <label class="custom-control-label" for="checkBox_1"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="customers-view.html" class="hstack gap-3">
                                                <div class="avatar-image avatar-md">
                                                    <img src="assets/images/avatar/1.png" alt="" class="img-fluid">
                                                </div>
                                                <div>
                                                    <span class="text-truncate-1-line">Alexandra Della</span>
                                                </div>
                                            </a>
                                        </td>
                                        <td><a href="apps-email.html">alex.della@outlook.com</a></td>
                                        <td>
                                            <select class="form-select form-control max-select" data-select2-selector="tag"
                                                data-max-select2="tag" multiple>
                                                <option value="success" data-bg="bg-success">VIP</option>
                                                <option value="info" data-bg="bg-info">Bugs</option>
                                                <option value="primary" data-bg="bg-primary">Team</option>
                                                <option value="teal" data-bg="bg-teal">Primary</option>
                                                <option value="success" data-bg="bg-success">Updates</option>
                                                <option value="warning" data-bg="bg-warning">Personal</option>
                                                <option value="danger" data-bg="bg-danger" selected>Promotions</option>
                                                <option value="indigo" data-bg="bg-indigo">Customs</option>
                                                <option value="primary" data-bg="bg-primary">Wholesale</option>
                                                <option value="danger" data-bg="bg-danger">Low Budget</option>
                                                <option value="teal" data-bg="bg-teal" selected>High Budget</option>
                                            </select>
                                        </td>
                                        <td><a href="tel:">+1 (375) 9632 548</a></td>
                                        <td>2023-04-05, 00:05PM</td>
                                        <td>
                                            <select class="form-control" data-select2-selector="status">
                                                <option value="success" data-bg="bg-success" selected>Active</option>
                                                <option value="warning" data-bg="bg-warning">Inactive</option>
                                                <option value="danger" data-bg="bg-danger">Declined</option>
                                            </select>
                                        </td>
                                        <td>
                                            <div class="hstack gap-2 justify-content-end">
                                                <a href="customers-view.html" class="avatar-text avatar-md">
                                                    <i class="feather feather-eye"></i>
                                                </a>
                                                <div class="dropdown">
                                                    <a href="javascript:void(0)" class="avatar-text avatar-md"
                                                        data-bs-toggle="dropdown" data-bs-offset="0,21">
                                                        <i class="feather feather-more-horizontal"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)">
                                                                <i class="feather feather-edit-3 me-3"></i>
                                                                <span>Edit</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item printBTN" href="javascript:void(0)">
                                                                <i class="feather feather-printer me-3"></i>
                                                                <span>Print</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)">
                                                                <i class="feather feather-clock me-3"></i>
                                                                <span>Remind</span>
                                                            </a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)">
                                                                <i class="feather feather-archive me-3"></i>
                                                                <span>Archive</span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)">
                                                                <i class="feather feather-alert-octagon me-3"></i>
                                                                <span>Report Spam</span>
                                                            </a>
                                                        </li>
                                                        <li class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)">
                                                                <i class="feather feather-trash-2 me-3"></i>
                                                                <span>Delete</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
