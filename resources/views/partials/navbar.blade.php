<!-- header -->
    <header>
        <!-- Topbar Start -->
        <div class="container-fluid bg-primary px-5 d-none d-lg-block">
            <div class="row gx-0">
                <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">

                </div>
                <div class="col-lg-4 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center" style="height: 45px;">
                        @guest
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"><small class="me-3 text-light"><i class="fa fa-sign-in-alt me-2"></i>Login</small></a>
                            @endif
                        @else
                            <div class="dropdown">
                            <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-home me-2"></i>{{ Auth::user()->name }}</small></a>
                                <div class="dropdown-menu rounded">
                                    <a href="{{ route('users.profile') }}" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> My Profile</a>
                                    <a href="{{ route('users.change-password') }}" class="dropdown-item"><i class="fas fa-cog me-2"></i> Account Settings</a>
                                    <a href="{{ route('logout') }}" class="dropdown-item"
                                       onclick="event.preventDefault();
                                       document.getElementById('logout-form').submit();">
                                        <i class="fas fa-power-off me-2"></i> Log Out
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
        <!-- Topbar End -->

        <!-- Navbar & Hero Start -->
        <div class="container-fluid position-relative p-0">
            <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
                <a href="" class="navbar-brand p-0">
                    <h1 class="m-0">
                        <img src="{{ asset('img/uniten_logo.png') }}" alt="Logo"> Accommodation
                    </h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        {{-- Staff only --}}
                        @if(Auth::check() && Auth::user()->role === 'staff')
                            <a href="{{ route('rooms.list') }}" class="nav-item nav-link">Manage Room</a>
                        @endif

                        {{-- Admin only --}}
                        @if(Auth::check() && Auth::user()->role === 'admin')
                            <div class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">User</a>
                                <div class="dropdown-menu m-0">
                                    <a href="{{ route('staff.index') }}" class="dropdown-item">Staff</a>
                                    <a href="{{ route('students.index') }}" class="dropdown-item">Student</a>
                                </div>
                            </div>
                        @endif

                        {{-- All authenticated users --}}
                        @auth
                            <a href="{{ route('bookings.index') }}" class="nav-item nav-link">Booking</a>
                        @endauth
                    </div>
                    {{-- Student only Book Now button --}}
                    @if(Auth::check() && Auth::user()->role === 'student')
                        <a href="{{ route('bookings.create') }}" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4">Book Now</a>
                    @endif
                </div>
            </nav>
        </div>
        <!-- Navbar & Hero End -->

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
            </div>
        </div>
        <!-- Header End -->

    </header>
