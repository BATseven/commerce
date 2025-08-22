<?php
ob_start();
require_once 'config.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userRole = $_SESSION['role'];
$userName = $_SESSION['username'];
date_default_timezone_set('GMT');
$dateTime = date('H:i A \o\n l, F j, Y', time()); // e.g., 11:54 AM GMT, Friday, August 22, 2025

global $pdo;
try {
    if (!$pdo) {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // Nombre d'utilisateurs
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $stmt->fetchColumn();

    // Nombre de produits
    $productCount = 0;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM products");
        $productCount = $stmt->fetchColumn();
    } catch (PDOException $e) {
        // Handle case where products table doesn't exist
        $productCount = 0;
    }

    // Récupérer les produits de l'utilisateur connecté
    $userId = $_SESSION['user_id'];
    $userProductCount = 0;
    $productByCategory = [];
    $products = [];
    $deletedProducts = [];
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE user_id = ? AND deleted = 0");
        $stmt->execute([$userId]);
        $userProductCount = $stmt->fetchColumn();

        // Fetch product counts by category for chart
        $stmt = $pdo->prepare("SELECT c.name, COUNT(p.product_id) as count FROM categories c LEFT JOIN products p ON c.category_id = p.category_id AND p.user_id = ? AND p.deleted = 0 GROUP BY c.category_id");
        $stmt->execute([$userId]);
        $productByCategory = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch user's products
        if ($userRole == 'user') {
            $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.user_id = ? AND p.deleted = 0");
            $stmt->execute([$userId]);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fetch deleted products for restore
            $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.user_id = ? AND p.deleted = 1");
            $stmt->execute([$userId]);
            $deletedProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Handle add product
            if (isset($_POST['add_product'])) {
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                $price = floatval($_POST['price']);
                $stock = intval($_POST['stock']);
                $category_id = intval($_POST['category_id']);
                $photo = '';

                if (!is_dir('Uploads')) {
                    mkdir('Uploads', 0777, true);
                }

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    $uploadDir = 'Uploads/';
                    $photo = $uploadDir . uniqid() . '_' . basename($_FILES['photo']['name']);
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
                }

                $stmt = $pdo->prepare("INSERT INTO products (user_id, name, description, price, stock, category_id, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$userId, $name, $description, $price, $stock, $category_id, $photo]);
                header("Location: dashboard.php?section=gestion-produits&message=Produit ajouté avec succès");
                exit;
            }

            // Handle modify product
            if (isset($_POST['modify_product'])) {
                $product_id = intval($_POST['product_id']);
                $name = trim($_POST['name']);
                $description = trim($_POST['description']);
                $price = floatval($_POST['price']);
                $stock = intval($_POST['stock']);
                $category_id = intval($_POST['category_id']);
                $photo_sql = '';

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
                    $uploadDir = 'Uploads/';
                    $photo = $uploadDir . uniqid() . '_' . basename($_FILES['photo']['name']);
                    move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
                    $photo_sql = ", photo = '$photo'";
                }

                $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ? $photo_sql WHERE product_id = ? AND user_id = ?");
                $stmt->execute([$name, $description, $price, $stock, $category_id, $product_id, $userId]);
                header("Location: dashboard.php?section=gestion-produits&message=Produit modifié avec succès");
                exit;
            }

            // Handle delete product (soft delete)
            if (isset($_GET['delete_product'])) {
                $product_id = intval($_GET['delete_product']);
                $stmt = $pdo->prepare("UPDATE products SET deleted = 1 WHERE product_id = ? AND user_id = ?");
                $stmt->execute([$product_id, $userId]);
                header("Location: dashboard.php?section=gestion-produits&message=Produit supprimé avec succès");
                exit;
            }

            // Handle restore product
            if (isset($_GET['restore_product'])) {
                $product_id = intval($_GET['restore_product']);
                $stmt = $pdo->prepare("UPDATE products SET deleted = 0 WHERE product_id = ? AND user_id = ?");
                $stmt->execute([$product_id, $userId]);
                header("Location: dashboard.php?section=gestion-produits&message=Produit restauré avec succès");
                exit;
            }
        }
    } catch (PDOException $e) {
        // Handle case where products table is missing or incorrect
        $products = [];
        $deletedProducts = [];
        $productByCategory = [];
        $userProductCount = 0;
    }

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Tableau de Bord - <?php echo ($userRole == 'admin') ? 'Admin' : ''; ?> Male-Fashion</title>
    <meta name="description" content="<?php echo ($userRole == 'admin') ? 'Tableau de bord pour administrer les utilisateurs et les produits.' : 'Tableau de bord pour gérer vos produits.'; ?>">
    <meta name="keywords" content="<?php echo ($userRole == 'admin') ? 'tableau de bord, admin, gestion utilisateurs, produits' : 'tableau de bord, gestion produits'; ?>">

    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/elegant-icons.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/slicknav.min.css">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Nunito Sans', sans-serif;
            margin: 0;
            padding: 0;
            transition: all 0.3s ease;
        }
        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background-color: #1e3a8a;
            color: white;
            padding-top: 20px;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar a {
            color: white;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            text-decoration: none;
            gap: 10px;
            transition: background-color 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #152e6f;
        }
        .content {
            margin-left: 250px;
            padding: 40px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            padding: 20px;
            height: 200px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        .card-title {
            font-size: 1.25rem;
            margin-bottom: 0.5rem;
            color: #1e3a8a;
        }
        .card-text {
            font-size: 1rem;
            color: #666;
            margin-bottom: 1rem;
        }
        .card .btn {
            margin-top: auto;
            width: 80%;
            margin-left: 10%;
            margin-right: 10%;
            background-color: #e7ab3c;
            border: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .card .btn:hover {
            background-color: #d99a2e;
            transform: scale(1.05);
        }
        .card i {
            font-size: 2rem;
            color: #1e3a8a;
            margin-bottom: 1rem;
        }
        .chart-container {
            margin-top: 20px;
            background: linear-gradient(135deg, #ffffff 0%, #f1f5f9 100%);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-250px);
            }
            .content {
                margin-left: 0;
            }
            .card {
                height: auto;
                min-height: 150px;
            }
            .card .btn {
                width: 100%;
                margin-left: 0;
                margin-right: 0;
            }
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-group { margin-bottom: 1rem; }
        .hidden { display: none; }
        .success { color: green; font-size: 14px; margin-bottom: 10px; }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4 class="text-center">Menu <?php echo ($userRole == 'admin') ? 'Admin' : 'Utilisateur'; ?></h4>
        <a href="dashboard.php"><i class="fa fa-home"></i> Accueil</a>
        <a href="shop.php"><i class="fa fa-shopping-bag"></i> Boutique</a>
        <?php if ($userRole == 'admin'): ?>
            <a href="gestion_users.php"><i class="fa fa-users"></i> Gestion Utilisateurs</a>
            <a href="validation_doc.php"><i class="fa fa-file-text"></i> Validation Documents</a>
        <?php endif; ?>
        <a href="cart.php"><i class="fa fa-shopping-cart"></i> Panier</a>
        <a href="contact.php"><i class="fa fa-envelope"></i> Contact</a>
        <?php if ($userRole == 'admin'): ?>
            <a href="reglages.php"><i class="fa fa-cog"></i> Paramétrage</a>
            <a href="statistics_dashboard.php"><i class="fa fa-bar-chart"></i> Statistiques Globales</a>
        <?php endif; ?>
        <?php if ($userRole == 'user'): ?>
            <a href="ajouter_article.php"><i class="fa fa-plus-circle"></i> Ajouter un Article</a>
            <a href="?section=gestion-produits"><i class="fa fa-shopping-cart"></i> Gestion Produits</a>
        <?php endif; ?>
        <a href="logout.php"><i class="fa fa-sign-out"></i> Déconnexion</a>
    </div>

    <div class="content">
        <div class="dashboard-header">
            <h2 class="text-blue">Tableau de Bord - <?php echo htmlspecialchars($userName); ?></h2>
            <p class="text-muted">Dernière mise à jour: <?php echo $dateTime; ?></p>
        </div>

        <?php if (isset($_GET['message'])): ?>
            <p class="success"><?php echo htmlspecialchars($_GET['message']); ?></p>
        <?php endif; ?>
        <?php if ($userProductCount === 0 && $productCount === 0): ?>
            <p class="error">Aucun produit trouvé. Veuillez vérifier que la table products est correctement configurée.</p>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6 col-sm-6 mb-3">
                <div class="card">
                    <i class="fa fa-users"></i>
                    <h4 class="card-title">Utilisateurs</h4>
                    <p class="card-text"><?php echo number_format($userCount); ?></p>
                </div>
            </div>
            <div class="col-md-6 col-sm-6 mb-3">
                <div class="card">
                    <i class="fa fa-shopping-bag"></i>
                    <h4 class="card-title">Produits</h4>
                    <p class="card-text"><?php echo number_format($productCount); ?></p>
                </div>
            </div>
        </div>

        <div class="row">
            <?php if ($userRole == 'admin'): ?>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card">
                        <i class="fa fa-users"></i>
                        <h4 class="card-title">Gestion Utilisateurs</h4>
                        <p class="card-text">Gérez les utilisateurs et leurs droits.</p>
                        <a href="gestion_users.php" class="btn btn-primary"><i class="fa fa-eye"></i> Voir</a>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card">
                        <i class="fa fa-file-text"></i>
                        <h4 class="card-title">Validation Documents</h4>
                        <p class="card-text">Validez les documents soumis.</p>
                        <a href="validation_doc.php" class="btn btn-primary"><i class="fa fa-eye"></i> Voir</a>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card">
                    <i class="fa fa-shopping-bag"></i>
                    <h4 class="card-title">Boutique</h4>
                    <p class="card-text">Parcourez les produits disponibles.</p>
                    <a href="shop.php" class="btn btn-primary"><i class="fa fa-eye"></i> Voir</a>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card">
                    <i class="fa fa-shopping-cart"></i>
                    <h4 class="card-title">Panier</h4>
                    <p class="card-text">Consultez votre panier.</p>
                    <a href="cart.php" class="btn btn-primary"><i class="fa fa-eye"></i> Voir</a>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card">
                    <i class="fa fa-envelope"></i>
                    <h4 class="card-title">Contact</h4>
                    <p class="card-text">Contactez l'assistance.</p>
                    <a href="contact.php" class="btn btn-primary"><i class="fa fa-envelope"></i> Contacter</a>
                </div>
            </div>
            <?php if ($userRole == 'admin'): ?>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card">
                        <i class="fa fa-cog"></i>
                        <h4 class="card-title">Paramétrage</h4>
                        <p class="card-text">Configurez les paramètres.</p>
                        <a href="reglages.php" class="btn btn-primary"><i class="fa fa-cog"></i> Configurer</a>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card">
                        <i class="fa fa-bar-chart"></i>
                        <h4 class="card-title">Statistiques Globales</h4>
                        <p class="card-text">Analysez les performances.</p>
                        <a href="statistics_dashboard.php" class="btn btn-primary"><i class="fa fa-bar-chart"></i> Analyser</a>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($userRole == 'user'): ?>
                <div class="col-md-4 col-sm-6 mb-3">
                    <div class="card">
                        <i class="fa fa-plus-circle"></i>
                        <h4 class="card-title">Ajouter un Produit</h4>
                        <p class="card-text">Ajoutez un nouveau produit à vendre.</p>
                        <a href="ajouter_article.php" class="btn btn-primary"><i class="fa fa-plus-circle"></i> Ajouter</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="text-center mt-4">
            <form action="logout.php" method="post" style="display:inline;">
                <button type="submit" class="btn btn-danger">Déconnexion</button>
            </form>
        </div>

        <?php if ($userRole == 'user'): ?>
            <div id="gestion-produits" class="<?php echo isset($_GET['section']) && $_GET['section'] === 'gestion-produits' ? '' : 'hidden'; ?>">
                <h2 class="text-2xl font-bold mb-4">Gestion des Produits</h2>
                <a href="ajouter_article.php" class="bg-green-500 text-white p-2 rounded mb-4 inline-block">Ajouter un Produit</a>

                <h3 class="text-xl font-bold mb-2">Liste des Produits</h3>
                <table class="mb-4">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Catégorie</th>
                            <th>Photo</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['product_id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['price'], 2); ?> €</td>
                                <td><?php echo $product['stock']; ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? 'Non catégorisé'); ?></td>
                                <td><?php if ($product['photo']) echo '<img src="' . htmlspecialchars($product['photo']) . '" alt="Photo" width="50">'; ?></td>
                                <td>
                                    <a href="ajouter_article.php?id=<?php echo $product['product_id']; ?>" class="bg-yellow-500 text-white p-1 rounded">Modifier</a>
                                    <a href="?section=gestion-produits&delete_product=<?php echo $product['product_id']; ?>" class="bg-red-500 text-white p-1 rounded" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <h3 class="text-xl font-bold mb-2">Produits Supprimés</h3>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deletedProducts as $product): ?>
                            <tr>
                                <td><?php echo $product['product_id']; ?></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>
                                    <a href="?section=gestion-produits&restore_product=<?php echo $product['product_id']; ?>" class="bg-green-500 text-white p-1 rounded">Restaurer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <div class="chart-container">
            <canvas id="userProductChart"></canvas>
        </div>
    </div>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        // Initialisation du graphique
        const ctx = document.getElementById('userProductChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($cat) { return "'" . addslashes($cat['name']) . "'"; }, $productByCategory)); ?>],
                datasets: [{
                    label: 'Nombre de Produits par Catégorie',
                    data: [<?php echo implode(',', array_map(function($cat) { return $cat['count']; }, $productByCategory)); ?>],
                    backgroundColor: '#e7ab3c',
                    borderColor: '#d99a2e',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Nombre de Produits' }
                    },
                    x: {
                        title: { display: true, text: 'Catégories' }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>
<?php
ob_end_flush();
?>