<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completez votre réservation</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50  flex flex-col h-screen justify-between  text-gray-800">
    <x-header />
    <main class=" px-20 ">
        <div class=" text-[#383838] pt-18 pb-10 text-2xl " >
            Complétez votre réservation
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:grid-col-2 " >
            <x-card />
            <x-card2 />
            <x-card3 />
        </div>
    </main>
    <x-footer />
    <div class="min-h-[144px] mt-4" ></div>

</body>
</html>
