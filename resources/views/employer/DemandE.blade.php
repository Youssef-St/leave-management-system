

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">   
    

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

   <link rel="stylesheet" href="/css/employe/DemandE.css">
  <link href="/css/app.css" rel="stylesheet">  <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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




        <div class="header">
          <!-- Zone gauche : recherche -->
          <div class="left-section">
              <span class="search-icon">
                <!-- Utilise une icône SVG moderne -->
  
              </span>      
          </div>

          <!-- Zone droite : cloche + séparateur + profil -->
          <div class="right-section">
            <div class="profile">
              <div class="avatar">
                <img src="{{ asset('images/prof.png') }}" alt="photo">
              </div>
              <span class="profile-text"></span>
              <!-- MENU DEROULANT -->
              <div class="menu-profil">
                <ul>
                  <li><a href="#" class="profileCard" onclick="toggleProfileCard(event)">Afficher le profil</a></li>
                  <li><a href="#" class="change-password-link">Changer le mot de passe</a></li>           
                </ul>
              </div>
            </div>
          </div>
        </div>

      @if(session('success'))
        <div class="alert alert-success">
          {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger">
          {{ session('error') }}
        </div>
      @endif

      <div class="profile-container">
          <div id="profileOverlay" class="overlay">
              <div class="profile-card-modern">
                  <button class="close-btn" onclick="toggleProfileCard()">&times;</button>
                  <img src="{{ asset('images/prof.png') }}" alt="Avatar" class="profile-avatar">
                  <h2>Profil utilisateur</h2>
                  <div class="profile-info-list">
                      <div class="profile-info-item">
                          <span class="profile-info-label">Nom :</span>
                          <span>{{ auth()->user()->nom }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Prénom :</span>
                          <span>{{ auth()->user()->prenom }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Email :</span>
                          <span>{{ auth()->user()->email }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Matricule :</span>
                          <span>{{ auth()->user()->matricule }}</span>
                      </div>

                  </div>
                  <button class="edit-btn" onclick="toggleEditProfile()">Modifier</button>
              </div>
          </div>
      </div>

      <div id="editProfileForm" class="overlay" style="display:none;">
          <div class="profile-card-modern">
              <button class="close-btn" onclick="toggleEditProfile()">&times;</button>
              <h2>Modifier Profil</h2>
              <form method="POST" action="{{ route('profil.update') }}">
                  @csrf
                  @method('PATCH')
                  
                  <div>
                      <label>Nom :</label>
                      <input class = "modal-input" type="text" name="nom" value="{{ auth()->user()->nom }}">
                  </div>
                  <div >
                      <label>Prénom :</label>
                      <input class = "modal-input" type="text" name="prenom" value="{{ auth()->user()->prenom }}">
                  </div>
                  <div >
                      <label>Email :</label>
                      <input class = "modal-input" type="email" name="email" value="{{ auth()->user()->email }}">
                  </div>
                  <!-- Ajoute d'autres champs si nécessaire -->
                  <button type="submit" class="save-btn">Enregistrer</button>
              </form>
          </div>
      </div>



                <!-- Partie changement de mot de passe -->
                <div class="modal-overlay" id="modalPassOverlay" style="display:none;">
                  <div class="modal-card">
                    <h2>Changer le mot de passe&nbsp;:</h2>

                  <form id="changePassForm" method="POST" action="{{ route('user.change-password') }}">
                    @csrf
                    <label for="oldPass">Ancien mot de passe&nbsp;:</label>
                    <input type="password" id="oldPass" class="modal-input" name="old_pass" autocomplete="current-password" required>

                    <label for="newPass">Nouveau mot de passe&nbsp;:</label>
                    <input type="password" id="newPass" class="modal-input" name="new_pass" autocomplete="new-password" required>

                    <button type="submit" class="modal-btn">Enregistrer</button>
                  </form>

                  </div>
                </div>
                               

                
<div class="container">
    <h2>Demande de congé</h2>
    
    <div >
        <b>Mon solde de congés :</b> {{ $solde }} jours
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('conges.demande') }}">
        @csrf
        <div >
            <label for="type_conge_id">Type de congé</label>
            <select id="type_conge_id" name="type_conge_id" class="form-control" required>
                <option value="">Choisir</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}">{{ $type->nom }}</option>
                @endforeach
            </select>
        </div>
        <div >
            <label for="date_debut">Date début</label>
            <input id="date_debut" type="date" name="date_debut" class="form-control" required>
        </div>
        <div >
            <label for="date_fin">Date fin</label>
            <input id="date_fin" type="date" name="date_fin" class="form-control" required>
        </div>
        <div >
            <label for="commentaire">Commentaire</label>
            <textarea id="commentaire" name="commentaire" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Envoyer</button>
    </form>

    <hr>

<h4>Mes demandes de congés</h4>

<table >
    <thead>
        <tr>
            <th>Type</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Commentaire</th>
            <th>Statut</th>
            <th>Reponse Commentair</th>
        </tr>
    </thead>
    <tbody>
        @forelse($demandes as $demande)
            <tr>
                <td>{{ $demande->typeConge->nom ?? 'N/A' }}</td>
                <td>{{ $demande->date_debut }}</td>
                <td>{{ $demande->date_fin }}</td>
                <td>{{ $demande->commentaire }}</td>
                <td>
                    @if($demande->statut === 'En cours')
                        <span class="badge bg-warning text-dark">{{ $demande->statut }}</span>
                    @elseif($demande->statut === 'Validé')
                        <span class="badge bg-success">{{ $demande->statut }}</span>
                    @elseif($demande->statut === 'Rejeté')
                        <span class="badge bg-danger">{{ $demande->statut }}</span>
                    @else
                        <span class="badge bg-secondary">{{ $demande->statut }}</span>
                    @endif
                </td>
                <td>{{ $demande->reponse_commentaire }}</td>
            </tr>
        @empty
            <tr>
                <td>Aucune demande trouvée</td>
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
    function toggleProfileCard(event) {
        if (event) event.preventDefault();
        const overlay = document.getElementById('profileOverlay');
        overlay.style.display = (overlay.style.display === 'flex') ? 'none' : 'flex';
        document.getElementById('editProfileForm').style.display = 'none';
    }
    function toggleEditProfile(event) {
        if (event) event.preventDefault();
        const form = document.getElementById('editProfileForm');
        form.style.display = (form.style.display === 'flex') ? 'none' : 'flex';
        document.getElementById('profileOverlay').style.display = 'none';
}

    // Ouvre la modale quand on clique sur "Changer le mot de passe"
    document.querySelectorAll('.change-password-link').forEach(function(link) {
      link.addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById('modalPassOverlay').style.display = 'flex';
      });
    });
    // Fermer la modale si on clique en dehors de la carte
    document.getElementById('modalPassOverlay').addEventListener('click', function(e) {
      if(e.target === this) this.style.display = 'none';
    });



</script>

</body>
</html>

