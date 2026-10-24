<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🏨 Hôtel CRM</a>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
                <a
                    class="nav-link @if(str_contains(Route::currentRouteName(), 'stays')) active @endif"
                    href="{{ route('stays.index') }}"
                >Séjours</a>
            </li>
            <li class="nav-item">
                <a
                    class="nav-link @if(str_contains(Route::currentRouteName(), 'customers')) active @endif"
                    href="{{ route('customers.index') }}"
                >Clients</a>
            </li>
        </ul>
        <span class="navbar-text text-white-50">
            Administration
        </span>
    </div>
</nav>