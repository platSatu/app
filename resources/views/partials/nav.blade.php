<nav class="nxl-navigation">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="{{route('dashboard')}}" class="b-brand">
                    <!-- ========   change your logo hear   ============ -->
                    <img src="{{ asset('') }}/images/logo-full.png" alt="PLAT SATU DIGITAL" class="logo logo-lg" width="120" />
                    <img src="{{ asset('') }}/images/logo-full.png" alt="PLAT SATU DIGITAL" class="logo logo-sm" width="120"/>
                </a>
            </div>
            <div class="navbar-content">
                <ul class="nxl-navbar">
                    <li class="nxl-item nxl-caption">
                        <label>Menu</label>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Dashboards</span><span class="nxl-arrow"></span>
                        </a>
                       
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-power"></i></span>
                            <span class="nxl-mtext">Service</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                           
                            <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">POS</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Order</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Product</a></li>
                                </ul>
                            </li>
                             <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Online Store</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Category</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Packages</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Deposit</a></li>
                                </ul>
                            </li>
                             <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Membership</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">User</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Promo</a></li>
                                </ul>
                            </li>
                            <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Absensi</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">User</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Jadwal</a></li>
                                </ul>
                            </li>
                            <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Pembayaran</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">User</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Setting</a></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-power"></i></span>
                            <span class="nxl-mtext">Admin Dashboard</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                           
                            <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">User</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="{{route('admin.users.index')}}">User</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{route('admin.roles.index')}}">Role</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">History</a></li>
                                </ul>
                            </li>
                             <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Packages</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="{{route('admin.categorypackage.index')}}">Category</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{route('admin.package.index')}}">Packages</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{route('admin.user_voucher.index')}}">Vouchers</a></li>
                                </ul>
                            </li>
                             <li class="nxl-item nxl-hasmenu">
                                <a href="javascript:void(0);" class="nxl-link">
                                    <span class="nxl-mtext">Deposit</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                </a>
                                <ul class="nxl-submenu">
                                    <li class="nxl-item"><a class="nxl-link" href="javascript:void(0);">Data</a></li>
                                    
                                </ul>
                            </li>
                        </ul>
                    </li>
                   
                </ul>
                
            </div>
        </div>
    </nav>