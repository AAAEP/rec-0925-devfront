<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completez votre réservation</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 flex flex-col h-screen justify-between  text-gray-800">
    <x-header />
    <main class="container   mx-auto px-4 py-8">
        <div class="px-6 text-[#383838] pt-[65px] pb-[58px] text-2xl " >
            Complétez votre reservation
        </div>
        <div class="flex justify-between " >
            <x-card />
            <x-card2 />
            <x-card3 />
        </div>
    </main>
    <x-footer />

</body>
</html>
