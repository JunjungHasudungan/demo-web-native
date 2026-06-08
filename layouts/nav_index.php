<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../public/css/style.css">
    <title>Document</title>
</head>
<body>
    <nav class="navbar" id="app">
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
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp, ref } = Vue

        createApp({
        setup() {
            const showMenu = ref(false)
            return {
                showMenu,
            }
        }
        }).mount('#app')
    </script>
</body>
</html>