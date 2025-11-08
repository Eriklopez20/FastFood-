<div class="sidebar-color">
    <link rel="stylesheet" href="{{ asset('fastfood/css/sidebar.css') }}">

    <aside class="main-sidebar sidebar-dark-blue elevation-4">
        <!-- Brand Logo -->
        <a href="{{ route('dashboard') }}" class="brand-link text-decoration-none">
            <img src="{{ asset('fastfood/images/icon/burger_blanca.svg') }}" class="brand-image" alt="Logo">
            <span class="brand-text fw-bold">Fast Food</span>
        </a>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- User Info -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center border-bottom">
                <div class="image">
                    @if (isset(Auth::user()->person->avatar))
                        <img src="{{ asset('storage/' . Auth::user()->person->avatar) }}" class="img-circle elevation-2"
                            alt="User Image">
                    @else
                        <img src="{{ asset('fastfood/images/blanco.png') }}" class="img-circle elevation-2"
                            alt="User Image">
                    @endif
                </div>
                <div class="info ms-2">
                    <span class="d-block text-white fw-semibold">{{ Auth::user()->name }}</span>
                    <small class="text-white">{{ Auth::user()->roles->pluck('name')->implode(', ') }}</small>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">

                    <!-- SECCIÓN ADMINISTRACIÓN -->
                    @role('Admin')
                        <li class="nav-header text-uppercase text-white fw-bold">Administración</li>

                        <li class="nav-item">
                            <a href="{{ route('categories.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-list"></i>
                                <p>Categorías</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('products.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-burger"></i>
                                <p>Productos</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('inventory.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-truck-ramp-box"></i>
                                <p>Inventario</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('payment_methods.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-money-bill"></i>
                                <p>Métodos de Pago</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('tables.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-table"></i>
                                <p>Mesas</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('users.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Gestión de Usuarios</p>
                            </a>
                        </li>
                    @endrole

                    <!-- SECCIÓN Mesero -->
                    @role('Mesero')
                        <li class="nav-header text-uppercase text-white fw-bold">Administración</li>

                        @php
                            $pedidosListos = session('pedidosListos', 0);
                        @endphp

                        <li class="nav-item">
                            <a href="{{ route('waiter.ordersReady') }}"
                                class="nav-link d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="nav-icon fas fa-bell"></i>
                                    <p>Pedidos Preparados</p>
                                </div>
                                @if ($pedidosListos > 0)
                                    <span class="badge bg-danger rounded-pill me-2">{{ $pedidosListos }}</span>
                                @endif
                            </a>
                        </li>



                    @endrole

                    <!-- SECCIÓN COCINA -->
                    @role('Cocina')
                        <li class="nav-header text-uppercase text-white fw-bold">Administración</li>

                        <li class="nav-item">
                            <a href="{{ route('kitchen.orders') }}" class="nav-link">
                                <i class="nav-icon fas fa-list"></i>
                                <p>Comandas</p>
                            </a>
                        </li>
                    @endrole

                    <!-- SECCIÓN OPERACIONES -->
                    @hasanyrole('Admin|Cajero|Mesero')
                        <li class="nav-header text-uppercase text-white fw-bold mt-3">Operaciones</li>

                        <li class="nav-item">
                            <a href="{{ route('sales.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-cash-register"></i>
                                <p>Ventas</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('reports.sales') }}" class="nav-link">
                                <i class="nav-icon fas fa-chart-line"></i>
                                <p>Reporte de Ventas</p>
                            </a>
                        </li>
                    @endhasanyrole

                    <!-- SECCIÓN PERFIL -->
                    <li class="nav-header text-uppercase  text-white fw-bold mt-3">Cuenta</li>

                    <li class="nav-item">
                        <a href="{{ route('logout') }}" class="nav-link"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Cerrar Sesión</p>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf
                        </form>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>
</div>
