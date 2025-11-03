<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord - Micro-Finances RDC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            padding-top: 80px; /* Ajuster pour l'espacement avec la navbar fixe */
        }
        .dashboard-header {
            background-color: #007bff;
            color: white;
            padding: 20px;
            border-radius: 5px;
        }
        .card {
            margin-top: 20px;
        }
        .card-body {
            background-color: #f8f9fa;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
        }
        footer {
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- MENU DE NAVIGATION -->
<?php include 'menu-connexion.php'; ?>

<!-- SECTION TABLEAU DE BORD -->
<div class="container">
    <div class="row">
        <!-- Titre du tableau de bord -->
        <div class="col-12 dashboard-header">
            <h1 class="text-center">Bienvenue, Divin !</h1>
            <p class="text-center">Voici les informations liées à votre compte et vos micro-finances.</p>
        </div>

        <!-- Informations personnelles -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nom complet :</strong> Divin</p>
                    <p><strong>Email :</strong> divinbadidi@gmail.com</p>
                    <p><strong>Micro-Finances :</strong></p>
                    <ul>
                        <li>Micro-Finance 1</li>
                        <li>Micro-Finance 2</li>
                    </ul>
                    <a href="#" class="btn btn-custom">Modifier les informations</a>
                </div>
            </div>
        </div>

        <!-- Historique des transactions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Historique des transactions</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Montant</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>2025-04-18</td>
                                <td>5000 FC</td>
                                <td>Terminé</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>2025-04-10</td>
                                <td>15000 FC</td>
                                <td>En attente</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>2025-03-30</td>
                                <td>2000 FC</td>
                                <td>Terminé</td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="#" class="btn btn-custom">Voir toutes les transactions</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des États des Inscriptions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>État des Inscriptions</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Micro-Finance</th>
                                <th>État de l'Inscription</th>
                                <th>Dernière Mise à Jour</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Micro-Finance 1</td>
                                <td>Confirmée</td>
                                <td>2025-04-17</td>
                            </tr>
                            <tr>
                                <td>Micro-Finance 2</td>
                                <td>En attente</td>
                                <td>2025-04-10</td>
                            </tr>
                            <tr>
                                <td>Micro-Finance 3</td>
                                <td>Refusée</td>
                                <td>2025-03-25</td>
                            </tr>
                        </tbody>
                    </table>
                    <a href="#" class="btn btn-custom">Voir toutes les inscriptions</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des Notifications -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Notifications</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item">Vous avez une nouvelle inscription en attente.</li>
                        <li class="list-group-item">Micro-Finance 2 a mis à jour son statut.</li>
                        <li class="list-group-item">Votre demande d'adhésion a été confirmée.</li>
                    </ul>
                    <a href="#" class="btn btn-custom">Voir toutes les notifications</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PIED DE PAGE -->
<footer class="bg-dark text-white text-center py-3">
    <p>&copy; 2025 Micro-Finances RDC - Tous droits réservés</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
