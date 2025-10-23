

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">   
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <div class="logo-text">L<span class="Lettre">M</span>S</div>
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

        <div class="header">
          <!-- Zone gauche : recherche -->
            <div class="left-section">
                <input type="text" class="search-input" placeholder="recherche">
                <span class="search-icon">
                  <!-- Utilise une icône SVG moderne -->
                  <svg width="20" height="20" fill="none" stroke="#6373a7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="9" r="7"/>
                    <line x1="15" y1="15" x2="19" y2="19"/>
                  </svg>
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
                    <li><a href="#" class="soldeCardLink" onclick="toggleSoldeCard(event)">Recharger solde congés</a></li>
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
      <!--Profile-->
      <div class="profile-container">
          <div id="profileOverlay" class="overlay">
              <div class="profile-card-modern">
                  <button class="close-btn" onclick="toggleProfileCard()">&times;</button>
                  <img src="{{ asset('images/prof.png') }}" alt="Avatar" class="profile-avatar">
                  <h2>Profil utilisateur</h2>
                  <div class="profile-info-list">
                      <div class="profile-info-item">
                          <span class="profile-info-label">Nom :</span>
                          <span>{{ $user->nom }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Prénom :</span>
                          <span>{{ $user->prenom }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Email :</span>
                          <span>{{ $user->email }}</span>
                      </div>
                      <div class="profile-info-item">
                          <span class="profile-info-label">Matricule :</span>
                          <span>{{ $user->matricule }}</span>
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
                  
                  <div >
                      <label>Nom :</label>
                      <input class = "modal-input" type="text" name="nom" value="{{ $user->nom }}">
                  </div>
                  <div >
                      <label>Prénom :</label>
                      <input class = "modal-input" type="text" name="prenom" value="{{ $user->prenom }}">
                  </div>
                  <div >
                      <label>Email :</label>
                      <input class = "modal-input" type="email" name="email" value="{{ $user->email }}">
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
                        

        <!-- Carte pour recharger le solde des utilisateurs -->
        <div id="soldeCard" class="card-overlay">
            <div class="card-content">
                <span class="close" onclick="toggleSoldeCard(event)">&times;</span>
                <h3>💳 Recharger le solde de congés</h3>

                <!-- Formulaire POST simple -->
                <form method="POST" action="{{ route('chef.updateSoldeConges') }}">
                    @csrf
                    <div class="form-group">
                        <label for="solde_conges">Nouvelle valeur :</label>
                        <input type="number" name="solde_conges" id="solde_conges" min="0" required>
                    </div>

                    <button type="submit" class="btn-submit">Mettre à jour</button>
                </form>

                @if(session('success'))
                    <div class="success-message">{{ session('success') }}</div>
                @endif
            </div>
        </div>


                  <!--conteur -->
                  <div class = "count">
                  <div class="carde">
                      <h2>{{$nbUtilisateurs}}</h2>
                      <a href="{{ route('chef.employes') }}">Utilisateurs</a>
                  </div>
                  <div class="carde">
                      <h2>{{$nbTypes}}</h2>
                      <a href="{{ route('chef.type_conges') }}">Type Congés</a>
                  </div>                      
                  <div class="carde">
                      <h2>{{$nbDemandes}}</h2>
                      <a href="{{ route('chef.demandes') }}">Demande Congés</a>
                  </div>
                  <div class="carde">
                      <h2>{{$nbSorties}}</h2>
                      <a href="{{ route('chef.sortie-conges') }}">Sortie Congés</a>
                  </div>
                  </div> 

  <div class="conn"> 

      <div class="diagram-container1">
            <div class="diagram-title">Nombre d'accès au site par jour</div>
            <canvas id="visitesChart"></canvas>
     </div> 

      <div class="diagram-container2">
            <div class="diagram-title">Employés en congé vs non en congé</div>
            <canvas id="congeChart"></canvas>
     </div>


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




      // Graphique employés en congé / non en congé
new Chart(document.getElementById('congeChart'), {
    type: 'bar', // changer 'pie' en 'bar'
    data: {
        labels: ['Sortis en congé', 'Non sortis en congé'],
        datasets: [{
            label: 'Nombre d\'employés',
            data: [{{ $usersEnConge }}, {{ $usersNonConge }}],
            backgroundColor: ['#36A2EB', '#FFCE56']
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Nombre d\'employés'
                }
            },
            x: {
                title: {
                    display: true,
                    text: 'Statut'
                }
            }
        }
    }
});


    // Graphique visites par jour
    new Chart(document.getElementById('visitesChart'), {
        type: 'line',
        data: {
            labels: {!! $visitesParJour->pluck('date')->toJson() !!},
            datasets: [{
                label: 'Nombre d\'accès',
                data: {!! $visitesParJour->pluck('total')->toJson() !!},
                borderColor: '#0152a3',
                fill: false,
            }]
        }
    });

      function toggleSoldeCard(event) {
          if(event) event.preventDefault();

          const card = document.getElementById('soldeCard');
          const currentDisplay = window.getComputedStyle(card).display;

          if (currentDisplay === 'none') {
              card.style.display = 'flex';
          } else {
              card.style.display = 'none';
          }
      }
      document.addEventListener("DOMContentLoaded", function() {
          document.getElementById('soldeCard').style.display = 'none';
      });


      // Exemple simple de mise à jour (tu peux remplacer par appel AJAX Laravel)
      function updateSolde() {
          const solde = document.getElementById('solde_conges').value;
          if(!solde || solde < 0){
              alert('Veuillez entrer un nombre valide.');
              return;
          }

          // Ici tu peux appeler une route Laravel via fetch/AJAX pour mettre à jour le solde
          document.getElementById('message').innerText = 'Solde mis à jour pour tous les utilisateurs !';
          
          // Réinitialiser le champ
          document.getElementById('solde_conges').value = '';
      }
</script>
  <!-- JS Bootstrap et Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>

