<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand"
           href="{{ url('/admin') }}">
            POLGAN
        </a>

        <div class="collapse navbar-collapse">

            <ul class="navbar-nav">

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('dashboard') }}">
                        Dashboard
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('admin.users.index') }}">
                        Users
                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="{{ route('admin.products.index') }}">
                        Product
                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>
