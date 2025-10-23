<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Moderne</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        .left {
            width: 250px;
            background: linear-gradient(135deg, #2c3e50, #1a2530);
            color: white;
            padding: 20px 0;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }
        
        .logo {
            padding: 0 20px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }
        
        .logo h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .logo span {
            color: #4cd7c6;
        }
        
        .nav-links {
            list-style: none;
            flex-grow: 1;
        }
        
        .nav-links li {
            padding: 12px 20px;
            margin: 8px 0;
            display: flex;
            align-items: center;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .nav-links li:hover {
            background-color: rgba(255, 255, 255, 0.05);
            border-left: 4px solid #4cd7c6;
        }
        
        .nav-links li.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid #4cd7c6;
        }
        
        .nav-links li i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }
        
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .right {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        .content-header {
            margin-bottom: 30px;
        }
        
        .content-header h2 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .content-header p {
            color: #7f8c8d;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .card h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <div class="logo">
                <h1>Mon<span>Site</span></h1>
            </div>
            <ul class="nav-links">
                <li class="active"><i class="fas fa-home"></i> Accueil</li>
                <li><i class="fas fa-history"></i> Historique</li>
                <li><i class="fas fa-heart"></i> Favoris</li>
                <li><i class="fas fa-cog"></i> Paramètres</li>
                <li><i class="fas fa-user"></i> Profil</li>
                <li><i class="fas fa-envelope"></i> Messages</li>
                <li><i class="fas fa-chart-bar"></i> Statistiques</li>
            </ul>
            <div class="footer">
                <p>© 2023 MonSite. Tous droits réservés.</p>
            </div>
        </div>
        <div class="right">

        </div>
    </div>

    <script>
        // Ajout d'interactivité pour les éléments de menu
        document.querySelectorAll('.nav-links li').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-links li').forEach(li => {
                    li.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>