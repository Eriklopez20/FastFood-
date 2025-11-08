<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item mx-1">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block mx-1">
            <a href="" class="nav-link active">{{ trans('general.Home') }}</a>
        </li>
        
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        <button role="button" class="button-name">
            @guest
                <a href="{{ route('login') }}" class="text-decoration-none text-black">
                    <span>{{ trans('general.Log In') }}</span>
                </a>
            @else
                <span>{{ Auth::user()->name }}</span>
            @endguest
        </button>

        <li class="nav-item mx-1">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" data-bs-toggle="tooltip"
                data-bs-placement="bottom" data-bs-title="{{ trans('general.Full Screen Mode') }}">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
