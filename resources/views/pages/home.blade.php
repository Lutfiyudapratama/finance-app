@include('components.navbar')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>finance</title>
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .fade-in-animation {
            animation: fadeIn 0.8s ease-in forwards;
        }
    </style>
</head>
<body>
    <section class="bg-gray-800 text-white py-20">
        <div class="container mx-auto px-4 fade-in-animation">
            <h1 class="text-3xl font-bold mb-4">Selamat Datang di Dashboard Keuangan</h1>
            <p class="text-lg">Kelola keuangan Anda dengan mudah dan efisien.</p>
        </div>
    </section>
</body>
</html>