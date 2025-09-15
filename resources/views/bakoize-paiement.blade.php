<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completez votre réservation</title>
    @vite('resources/css/app.css')
</head>
<body class="">
    <x-header />
    <main class="flex gap-4 px-20 py-18 justify-between" >
        <div class="basis-[50%]" >
            <x-form/>
    <x-address/>
    <x-payment/>
        </div>
        <div class="basis-[50%] flex justify-center" >
            <x-informations/>
        </div>
    </main>


</body>
</html>
