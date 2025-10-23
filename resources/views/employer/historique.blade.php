

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">   
    

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="/css/chef/Historique.css">
  <link href="/css/app.css" rel="stylesheet">  <!-- Bootstrap CSS -->
  <!-- Bootstrap Icons -->
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Noto+Sans+JP:wght@100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
       <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <title>Plateforme e-Services</title>

</head>

<body>



<div class="sidebar" id="sidebar">
  <!-- Toggle button for collapse/expand -->
  <button class="toggle-button" onclick="toggleSidebar()">
    <svg id="toggleIcon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
         stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
      <path id="toggleArrow" d="M9 3v18"/>
    </svg>
  </button>

  <!-- Logo section -->
  <div class="logo-container">
  <!-- Logo section -->
  <div class="logo-container">
        <div class="logo-text">L<span class="Lettre">M</span>S</div>
  </div>
  </div>

  <ul class="menu">
    <li>
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
          stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="18" height="18" rx="2"/>
        <line x1="7" y1="7" x2="17" y2="7"/>
        <line x1="7" y1="11" x2="17" y2="11"/>
        <line x1="7" y1="15" x2="13" y2="15"/>
      </svg>

      <a href="{{ route('employe.dashboard') }}">Demande</a>
    </li>
    <li>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
        stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="10"/>
      <path d="M12 6v6l4 2"/>
    </svg>

      <a href="{{ route('employe.historique') }}">Historique</a>
    </li>

    <li>
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
          stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="3" width="12" height="18" rx="2"/>
        <path d="M21 12h-6"/>
        <path d="M18 9l3 3-3 3"/>
      </svg>


        <a href="{{ route('logout') }}"
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Déconnexion
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </li>
  </ul>
</div>
    
     
    <div class="main-content">

<div class="container">
    <h2>Historique des congés</h2>

    <!-- Sélection de l'année -->
    <form method="GET" action="{{ route('employe.historique') }}" class="mb-3">
        <label for="annee">Sélectionner une année :</label>
        <select name="annee" id="annee" class="form-select" onchange="this.form.submit()">
            @foreach($annees as $an)
                <option value="{{ $an }}" {{ $annee == $an ? 'selected' : '' }}>
                    {{ $an }}
                </option>
            @endforeach
        </select>
    </form>

    <!-- Tableau des demandes -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type de congé</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Commentaire</th>
                <th >Statut  </th>
                <th>Réponse chef</th>
            </tr>
        </thead>
        <tbody>
            @forelse($demandes as $demande)
                <tr>
                    <td>{{ $demande->typeConge->nom ?? 'N/A' }}</td>
                    <td>{{ $demande->date_debut }}</td>
                    <td>{{ $demande->date_fin }}</td>
                    <td>{{ $demande->commentaire ?? '-' }}</td>
                    <td>
                        @if($demande->statut == 'En cours')
                            <span class="badge bg-warning">En cours</span>
                        @elseif($demande->statut == 'Validé')
                            <span class="badge bg-success">Validé</span>
                        @else
                            <span class="badge bg-danger">Rejeté</span>
                        @endif
                    </td>
                    <td>{{ $demande->reponse_commentaire ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td >
                        Aucune demande pour l'année {{ $annee }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>



    </div>
    <script>

         function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const arrow = document.getElementById('toggleArrow');

        sidebar.classList.toggle('collapsed');

        if (sidebar.classList.contains('collapsed')) {
        arrow.setAttribute("d", "M15 3v18"); // vers la gauche
        } else {
        arrow.setAttribute("d", "M9 3v18"); // vers la droite
        
    }
  }


    const currentPage = window.location.pathname.split('/').pop();
    const links = document.querySelectorAll(".nav-item ul li a");

    links.forEach(link => {
        const linkPage = link.getAttribute("href").split('/').pop();
        if (linkPage === currentPage) {
            link.parentElement.classList.add("active");
        }
    });






</script>

</body>
</html>

