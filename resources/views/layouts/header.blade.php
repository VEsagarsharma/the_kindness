    <!-- Loader div -->
    <div id="loader" style="display: none;">
        <div class="spinner"></div>
    </div>
    <header class="site-header position-relative py-2 ps-2 ps-sm-3 d-flex align-items-center justify-content-start">
        <div class="logo">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('assets/images/kind-logo.png') }}" alt="Logo" width="180" height="101"></a>
        </div>
        <div class="right-action pe-5 d-flex align-items-center justify-content-between">
            <div class="points d-flex align-items-center justify-content-start" data-bs-placement="left" data-bs-toggle="tooltip" data-bs-title="Total Earning 8700">
                <img src="{{ asset('assets/images/coin.png') }}" width="40" height="41" alt="">
                <span class="total-points ms-2 d-inline-block">$12,300</span>
            </div>
            <div class="settings ms-2 ms-md-5">
                <a href="javascript:void(0);"><i class="fas fa-cog"></i></a>
            </div>
            <div class="user-account dropdown ms-2 ms-sm-4 me-2 me-sm-3 me-md-0">
                <div class="user-img dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('assets/images/user-img.png') }}" width="50" height="50" alt="">
                </div>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="javascript:void(0);">User Account</a></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>

            </div>

        </div>
        <div class="menu-icon position-absolute d-md-none">
            <div class="line"></div>
        </div>
    </header>



