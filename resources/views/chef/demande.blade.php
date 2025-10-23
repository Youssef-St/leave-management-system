

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">   
    

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="/css/chef/Demande.css">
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

<form class="Annee" method="GET" action="{{ route('chef.demandes') }}" class="mb-3">
    <label for="annee">Sélectionner une année :</label>
    <select name="annee" id="annee" class="form-select" onchange="this.form.submit()">
        @foreach($annees as $an)
            <option value="{{ $an }}" {{ $annee == $an ? 'selected' : '' }}>
                {{ $an }}
            </option>
        @endforeach
    </select>
</form>

<div class="container">
    <h3>Liste des demandes de congés</h3>

    <table class = "table">
        <thead>
            <tr>
                <th>Employé</th>
                <th>Type</th>
                <th>Date début</th>
                <th>Date fin</th>
                <th>Commentaire employé</th>
                <th  >Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($demandes as $demande)
                <tr>
                    <td>{{ $demande->user->nom ?? $demande->user_matricule }}</td>
                    <td>{{ $demande->typeConge->nom ?? 'N/A' }}</td>
                    <td>{{ $demande->date_debut }}</td>
                    <td>{{ $demande->date_fin }}</td>
                    <td>{{ $demande->commentaire }}</td>
                    <td class = "ici">
                    <span class="badge 
                        @if($demande->statut == 'En cours') bg-warning text-dark
                        @elseif($demande->statut == 'Validé') bg-success text-dark
                        @elseif($demande->statut == 'Rejeté') bg-danger  text-dark
                        @endif">
                        {{ $demande->statut }}
                    </span>
                    </td>
                    <td>
                        @if($demande->statut == 'En cours')
                            <form class="demandeC" action="{{ route('chef.demandes.updateStatut', $demande->id) }}" method="POST">
                                @csrf
                                <select name="statut" class="form-select mb-2" required>
                                    <option value="Validé">Accepter</option>
                                    <option value="Rejeté">Refuser</option>
                                </select>
                                <textarea name="commentaire_chef" class="form-control mb-2" placeholder="Commentaire (optionnel)"></textarea>
                                <button type="submit" class="btn btn-sm btn-primary">Valider</button>
                            </form>
                        @else
                            <small>{{ $demande->reponse_commentaire ?? '---' }}</small>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td  class="text-center">Aucune demande trouvée</td>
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

