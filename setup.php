<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; 

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['setup_db'])) {
        try {
            $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = file_get_contents('database.sql');
            $pdo->exec($sql);
            
            $message = "<div class='alert alert-success'>Database installed successfully! <a href='/auth/login.php'>Go to Login</a></div>";
        } catch (Exception $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Setup Business Management System</h4>
                    </div>
                    <div class="card-body text-center">
                        <?php echo $message; ?>
                        <p>It looks like the database has not been set up yet.</p>
                        <form method="POST">
                            <button type="submit" name="setup_db" class="btn btn-primary btn-lg">Install Database</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
