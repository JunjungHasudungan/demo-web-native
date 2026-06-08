<!DOCTYPE html>
<html lang="en">
<head>
    <!-- melakukan loading mesin .env -->
    <?php 
        require_once __DIR__ . '/vendor/autoload.php';

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($_ENV['APP_NAME'] ?? 'My App') ?></title>
</head>
<body>
    <!-- menggunakan file nav_index -->
     <?php include "../demo_web_native/layouts/nav_index.php"; ?>
</body>
</html>