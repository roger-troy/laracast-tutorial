@props([

    'title' => 'Laracasts'

])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>

        .max-w-400{
            max-width: 400px;
            margin: auto;
        }

        .card {
            background:grey;
            padding:1rem;
            text-align:center;
        }

        body{
            color: white;
        }

        nav > a {
            color: silver;
        }

    </style>
</head>
<body class="bg-gray-700 p-6 max-w-xl mx-auto">

    <nav>
        <a href="/">Home</a>

        <a href="/about">About Us!</a>

        <a href="/contact">Contact Us</a>

        <a href="/form">Form</a>

        <a href="/tasks">Tasks</a>

        <a href="/ideas">Ideas</a>
    </nav>
    <main>
        {{$slot}}
    </main>
</body>
</html>

