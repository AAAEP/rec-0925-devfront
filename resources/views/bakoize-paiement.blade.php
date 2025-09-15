<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
  <title>Complétez votre réservation</title>
  @vite('resources/css/app.css')
</head>

<body>
  <x-header />

  <main class="flex flex-col lg:flex-row gap-6 px-4 sm:px-8 lg:px-20 py-10 lg:py-18">
    <div class="w-full lg:basis-1/2">
      <x-form />
      <x-address />
      <x-payment />
    </div>

    <div class="w-full lg:basis-1/2 flex justify-center mt-8 lg:mt-0">
      <x-informations />
    </div>
  </main>
</body>

</html>