<style>
  .navbar .nav-link{
    font-size:1.2rem;
    padding:0.4rem;
    font-weight: bold;
  }
  .navbar .text-white {
  font-size: 1rem;
  font-weight: 500;
}
</style>
<nav class="navbar navbar-expand-lg navbar-light bg-primary">
  <div class="container-fluid">
<img src="{{asset('images/registre.png')}}" width="90" alt="" srcset="">    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ">
        <li class="nav-item me-3">
          <a class="nav-link active text-white" aria-current="page" href="#">Accueil</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link text-white" href="{{route('nouveaunes.index')}}">Nouveaux Né</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link text-white" href="{{route('declarations.index')}}">Déclaration</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link text-white" href="{{route('hopitaux.index')}}">Hopital</a>
        </li>
        <li class="nav-item me-3">
          <a class="nav-link text-white" href="{{route('communes.index')}}">Commune</a>
        </li>
       
      </ul>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success text-white " style="background-color:warning">
          Déconnexion
        </button>
      </form>
      
    </div>
  </div>
</nav>


<!-- <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
<img src="{{asset('images/registre.png')}}" width="90" alt="" srcset="">    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active text-light" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav> -->