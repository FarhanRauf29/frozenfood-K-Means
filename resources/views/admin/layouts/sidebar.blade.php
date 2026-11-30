<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header flex items-center py-4 px-6 h-header-height">
            <a href="/dashboard" class="b-brand flex items-center gap-3">

                {{-- <img src="../assets/images/logo-white.svg" class="img-fluid logo logo-lg" alt="logo" />
                <img src="../assets/images/favicon.svg" class="img-fluid logo logo-sm" alt="logo" /> --}}
            </a>
        </div>
        <div class="navbar-content h-[calc(100vh_-_74px)] py-2.5">
            <ul class="pc-navbar">


                <li class="pc-item">
                    <a href="{{ route('dashboard') }}" class="pc-link">
                        <span class="pc-micon">
                            <i data-feather="home"></i>
                        </span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>


                @if (Auth::user()->role === 'admin')
                    <li class="pc-item pc-caption"><label>MASTER DATA</label></li>

                    <li class="pc-item"><a href="{{ route('supplier.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="truck"></i></span>
                            <span class="pc-mtext">Supplier</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('merk.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="tag"></i></span>
                            <span class="pc-mtext">Merk</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('kategori.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="layers"></i></span>
                            <span class="pc-mtext">Kategori</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('subkategori.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="list"></i></span>
                            <span class="pc-mtext">Sub Kategori</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('produk.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="package"></i></span>
                            <span class="pc-mtext">Produk</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('staff.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="users"></i></span> {{-- users lebih cocok untuk staff --}}
                            <span class="pc-mtext">Staff</span></a>
                    </li>
                @endif


                @if (in_array(Auth::user()->role, ['admin', 'stafgudang']))
                    <li class="pc-item pc-caption"><label>PERSEDIAAN</label></li>

                    <li class="pc-item"><a href="{{ route('stok.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="archive"></i></span>
                            <span class="pc-mtext">Stok</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('barangmasuk.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="arrow-down-circle"></i></span>
                            <span class="pc-mtext">Barang Masuk</span></a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('barangkeluar.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="arrow-up-circle"></i></span>
                            <span class="pc-mtext">Barang Keluar</span>
                        </a>
                    </li>
                @endif


                @if (in_array(Auth::user()->role, ['admin', 'kepalagudang']))
                    <li class="pc-item pc-caption"><label>TRANSAKSI</label></li>

                    <li class="pc-item"><a href="{{ route('pelanggan.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="users"></i></span>
                            <span class="pc-mtext">Pelanggan</span></a>
                    </li>

                    <li class="pc-item"><a href="{{ route('penjualan.index') }}" class="pc-link">
                            <span class="pc-micon"><i data-feather="shopping-cart"></i></span>
                            <span class="pc-mtext">Penjualan</span></a>
                    </li>
                @endif


                {{-- <li class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link"><span class="pc-micon"> <i data-feather="align-right"></i>
                        </span><span class="pc-mtext">Menu levels</span><span class="pc-arrow"><i
                                class="ti ti-chevron-right"></i></span></a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="#!">Level 2.1</a></li>
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">Level 2.2<span class="pc-arrow"><i
                                        class="ti ti-chevron-right"></i></span></a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.1</a></li>
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.2</a></li>
                                <li class="pc-item pc-hasmenu">
                                    <a href="#!" class="pc-link">Level 3.3<span class="pc-arrow"><i
                                                class="ti ti-chevron-right"></i></span></a>
                                    <ul class="pc-submenu">
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.1</a></li>
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.2</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link">Level 2.3<span class="pc-arrow"><i
                                        class="ti ti-chevron-right"></i></span></a>
                            <ul class="pc-submenu">
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.1</a></li>
                                <li class="pc-item"><a class="pc-link" href="#!">Level 3.2</a></li>
                                <li class="pc-item pc-hasmenu">
                                    <a href="#!" class="pc-link">Level 3.3<span class="pc-arrow"><i
                                                class="ti ti-chevron-right"></i></span></a>
                                    <ul class="pc-submenu">
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.1</a></li>
                                        <li class="pc-item"><a class="pc-link" href="#!">Level 4.2</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="pc-item">
                    <a href="../other/sample-page.html" class="pc-link">
                        <span class="pc-micon">
                            <i data-feather="sidebar"></i>
                        </span>
                        <span class="pc-mtext">Sample page</span>
                    </a>
                </li> --}}
            </ul>
        </div>
    </div>
</nav>
