<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Draconomicon</title>
    {{-- GOOGLE FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cantata+One&family=Cinzel:wght@400..900&family=Lato:ital,wght@0,400;1,900&family=Lexend:wght@100..900&family=MedievalSharp&family=Miranda+Sans:ital,wght@0,400..700;1,400..700&family=Montserrat:wght@800&family=Orbitron:wght@400..900&family=Zen+Dots&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"> 
@vite(['resources/css/app.css', 'resources/js/app.js']) 
    {{-- SWIPER --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
   
  </head>
  <body>

    <x-navbar />
    <x-header />

 


    {{$slot}}

    <x-footer />

    {{-- Fontawesome --}}
    <script src="https://kit.fontawesome.com/7c80ed7f5d.js" crossorigin="anonymous"></script>
    {{-- Swiper --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

   

  </body>

</html>