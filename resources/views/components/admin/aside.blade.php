```blade
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        {{-- <img src="{{ asset('adminlte/dist/img/AdminLTELogo.png') }}"
             alt="AdminLTE Logo"
             class="brand-image img-circle elevation-3"
             style="opacity: .8"> --}}

        <span class="brand-text font-weight-light">
            {{ env('APP_NAME') }}
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('adminlte/dist/img/sywl.jpg') }}"
                     class="img-circle elevation-2">
            </div>

            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->name }}
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column"
                role="menu">

                @foreach ($routes as $route)

                    {{-- Section Header --}}
                    @if (isset($route['type']) && $route['type'] === 'header')

                        <li class="nav-header">
                            {{ $route['label'] }}
                        </li>

                    {{-- Normal Menu --}}
                    @else

                        <li class="nav-item">
                            <a href="{{ route($route['route_name']) }}"
                               class="nav-link {{ request()->routeIs($route['route_active']) ? 'active' : '' }}">

                                <i class="nav-icon {{ $route['icon'] }}"></i>

                                <p>
                                    {{ $route['label'] }}
                                </p>

                            </a>
                        </li>

                    @endif

                @endforeach

            </ul>
        </nav>
        <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->

</aside>
```
