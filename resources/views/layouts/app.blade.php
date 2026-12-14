<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Étoffe Royale - Boutique Textile</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            royal: {
                                50:  '#eef3fb',
                                100: '#d6e2f5',
                                200: '#aec5eb',
                                300: '#7fa3dd',
                                400: '#4f7fcc',
                                500: '#2f5fb3',
                                600: '#1e4a94',
                                700: '#143a75',
                                800: '#0f2b57',
                                900: '#0a1d3c',
                                950: '#060f22',
                            },
                            gold: {
                                50:  '#fdf9ec',
                                100: '#faf0c9',
                                200: '#f4df8e',
                                300: '#edc94f',
                                400: '#e6b52a',
                                500: '#c99a12',
                                600: '#a67c0d',
                                700: '#825f0c',
                                800: '#5e440d',
                                900: '#3f2e0c',
                            },
                            ink: {
                                800: '#14161d',
                                900: '#0d0f14',
                                950: '#08090d',
                            }
                        },
                        fontFamily: {
                            display: ['Georgia', 'serif'],
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="bg-ink-950 font-sans text-stone-300">

        <!-- Bande décorative dorée (haut) -->
        <div class="h-1.5 bg-gradient-to-r from-gold-300 via-gold-400 to-gold-500"></div>

        <x-header />

        @yield('content')

        <x-footer/>



        <!-- Script menu mobile -->
        <script>
            const menuBtn = document.getElementById('menuBtn');
            const mobileMenu = document.getElementById('mobileMenu');
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        </script>

        <style>
            .scrollbar-hide::-webkit-scrollbar { display: none; }
            .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        </style>

    </body>


</html>
