<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <title>MyTrain</title>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/train.js' ])
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

   
    <div id="themeOverlay" class="theme-transition-overlay"></div>

    @include('components.navbar')

    <main class="pt-20">
        @yield('content')
    </main>

</body>
</html>
