

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">   
    

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="/css/chef/Historique.css">
    <link href="/css/app.css" rel="stylesheet">  <!-- Bootstrap CSS -->
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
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
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="white"
           stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M3 9l9-7 9 7"/>
        <path d="M9 22V12h6v10"/>
      </svg>
      <a href="{{ route('chef.dashboard') }}">Accueil</a>
    </li>
    <li>
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="white"
           stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="7" r="4"/>
        <path d="M6.5 21v-2a4.5 4.5 0 0 1 9 0v2"/>
      </svg>
      <a href="{{ route('chef.employes') }}">Liste Employer</a>
    </li>

    <li>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M5 13l4 4L19 7"/>
        </svg>
      <a href="{{ route('chef.demandes') }}">Gérer les demandes</a>
    </li>
        <li>
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
          stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="3" y="7" width="18" height="13" rx="2" ry="2"/>
        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
      </svg>

      <a href="{{ route('chef.sortie-conges') }}">Sortie Conges</a>
    </li>

     <li>
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
              stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
          </svg>


        <a href="{{ route('chef.type_conges') }}">Types Conges</a>
  </li>
    <li>
      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
          stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/>
        <path d="M12 6v6l4 2"/>
      </svg>

      <a href="{{ route('chef.historique') }}">Historique</a>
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
    <h2>Historique des utilisateurs et demandes</h2>

    <!-- Formulaire pour sélectionner l'année -->
  <form class="Annee" method="GET" action="{{ route('chef.historique') }}">
      <label for="year">Sélectionnez l'année :</label>
      <select name="year" id="year">
          @foreach($years as $y)
              <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
          @endforeach
      </select>
      <button type="submit">Filtrer</button>
  </form>

    <h3>Utilisateurs créés en {{ $year }}</h3>
    <table>
      <thead>
        <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Email</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->matricule }}</td>
            <td>{{ $user->nom }}</td>
            <td>{{ $user->email }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <h3>Demandes de congés en {{ $year }}</h3>
    <table >
        <tr>
            <th>Utilisateur</th>
            <th>Date de début</th>
            <th>Date de fin</th>
            <th>Nombre de jours</th>
            <th>Statut</th>
        </tr>
        @foreach($demandes as $demande)
        <tr>
            <td>{{ $demande->user->nom }}</td>
            <td>{{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($demande->date_debut)->diffInDays(\Carbon\Carbon::parse($demande->date_fin)) + 1 }}</td>
            <td>   
               <span class="badge 
                @if($demande->statut == 'En cours') bg-warning 
                @elseif($demande->statut == 'Validé') bg-success 
                @elseif($demande->statut == 'Rejeté') bg-danger  
                @endif">
                {{ $demande->statut }}
            </span>
            </td>
        </tr>
        @endforeach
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

