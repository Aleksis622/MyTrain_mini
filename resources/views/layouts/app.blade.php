<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MyTrain</title>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
     
(function () {
    const stored = localStorage.getItem('theme')

    if (stored === 'dark' ||
        (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark')
    } else {
        document.documentElement.classList.remove('dark')
    }
})();
</script>

@vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

@include('components.navbar')

<main class="max-w-6xl mx-auto p-6">
@yield('content')
</main>

</body>
</html>