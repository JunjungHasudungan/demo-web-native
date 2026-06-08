<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/style.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <title>Document</title>
</head>
<body>
    <nav class="navbar" x-data="{ showMenu: false }">
        <div class="container">
            <a href="#" class="logo">
                <img src="https://flowbite.com/docs/images/logo.svg" alt="Logo">
                <span>Demo Native</span>
            </a>

            <button class="menu-toggle" id="menuToggle" @click="showMenu = !showMenu">
                =
            </button>

            <ul class="nav-menu" :class="{ show: showMenu }" id="navMenu">
                <li><a href="login.php">Login</a></li>
                <li><a href="#">Register</a></li>
            </ul>
        </div>
    </nav>
</body>
</html>