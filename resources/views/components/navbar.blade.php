<nav class="navbar navbar-expand-lg bg-body-tertiary fixed-top">
  <div class="container-fluid">

    <a class="navbar-brand" href="#">Blog</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('welcome') }}">Home</a>
        </li>

        @auth
        <li class="nav-item">
          <a class="nav-link" href="{{ route('form') }}">Form</a>
        </li>
        @endauth

        <li class="nav-item">
          <a class="nav-link" href="{{ route('index') }}">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('tags') }}">Tags</a>
        </li>
        
      </ul>

      <ul class="navbar-nav ms-auto">

        @auth
        <li class="nav-item">
          <a class="nav-link" href="{{ route('profile') }}">Profilo</a>
        </li>

        <li class="nav-item">
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link">Logout</button>
          </form>
        </li>

        @else
        <li class="nav-item">
          <a class="nav-link" href="{{ route('register') }}">Registrati</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('login') }}">Accedi</a>
        </li>
        @endauth

      </ul>

    </div>
  </div>
</nav>