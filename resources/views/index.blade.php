<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Idiomas en Monte Grande - Practica idiomas en bares</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
 
</head>
<body class="bg-gray-50">

    <!-- Navigation -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold text-gray-800">🗣️ Idiomas MG</h1>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="#inicio" class="nav-link text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Inicio</a>
                        <a href="#eventos" class="nav-link text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Eventos</a>
                        <a href="#sobre-nosotros" class="nav-link text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Sobre Nosotros</a>
                        <a href="#contacto" class="nav-link text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium">Contacto</a>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button class="mobile-menu-button text-gray-700 hover:text-indigo-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="inicio" class="gradient-bg text-white pt-24 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Practica Idiomas en 
                    <span class="text-yellow-300">Monte Grande</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-gray-200">
                    Únete a nuestras reuniones semanales en bares locales y mejora tu fluidez conversacional
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button class="bg-yellow-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition-colors">
                        🎯 Próximo Evento
                    </button>
                    <button class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-gray-900 transition-colors">
                        📱 Únete al Grupo
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content - Two Columns -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12">
                
                <!-- Left Column -->
                <div class="space-y-8">
                    <div class="card-hover bg-gradient-to-br from-blue-50 to-indigo-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-blue-500 text-white p-3 rounded-lg mr-4">
                                🌍
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">¿Qué Hacemos?</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            Organizamos encuentros semanales en bares y cafeterías de Monte Grande donde personas de todos los niveles se reúnen para practicar idiomas de forma natural y divertida. Cada evento tiene un ambiente relajado donde puedes conversar en inglés, portugués, italiano y más.
                        </p>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-green-50 to-emerald-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-green-500 text-white p-3 rounded-lg mr-4">
                                👥
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">Para Todos los Niveles</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            No importa si eres principiante o avanzado. Nuestros grupos se organizan por nivel y siempre hay facilitadores que ayudan a mantener las conversaciones fluidas. El objetivo es crear un espacio seguro donde puedas practicar sin miedo a cometer errores.
                        </p>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-purple-50 to-violet-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-purple-500 text-white p-3 rounded-lg mr-4">
                                📍
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">Ubicaciones Locales</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            Rotamos entre diferentes bares y cafeterías de Monte Grande para que conozcas nuevos lugares mientras practicas. Cada ubicación es cuidadosamente seleccionada por su ambiente acogedor y facilidades para grupos de conversación.
                        </p>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-8">
                    <div class="card-hover bg-gradient-to-br from-orange-50 to-red-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-orange-500 text-white p-3 rounded-lg mr-4">
                                ⏰
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">Horarios Flexibles</h3>
                        </div>
                        <div class="text-gray-600 space-y-3">
                            <p><strong>Martes:</strong> Inglés Principiantes - 19:00 hs</p>
                            <p><strong>Jueves:</strong> Inglés Avanzado - 20:00 hs</p>
                            <p><strong>Sábados:</strong> Idiomas Múltiples - 18:00 hs</p>
                            <p class="text-sm text-gray-500 mt-4">
                                *Los horarios pueden variar según la temporada. Siempre confirmamos por WhatsApp.
                            </p>
                        </div>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-pink-50 to-rose-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-pink-500 text-white p-3 rounded-lg mr-4">
                                🎉
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">Eventos Especiales</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            Organizamos noches temáticas, celebraciones de días internacionales, intercambios culturales y workshops especiales. También tenemos eventos al aire libre en verano y actividades navideñas en diciembre.
                        </p>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-teal-50 to-cyan-100 p-8 rounded-xl">
                        <div class="flex items-center mb-4">
                            <div class="bg-teal-500 text-white p-3 rounded-lg mr-4">
                                💡
                            </div>
                            <h3 class="text-2xl font-semibold text-gray-800">¿Por Qué Funciona?</h3>
                        </div>
                        <p class="text-gray-600 leading-relaxed">
                            La práctica conversacional en un ambiente social es la forma más efectiva de mejorar la fluidez. Combinamos el aprendizaje con diversión, creando memorias positivas que hacen que el idioma se fije mejor en tu memoria.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Eventos Section -->
    <section id="eventos" class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Próximos Eventos</h2>
                <p class="text-xl text-gray-600">No te pierdas nuestras próximas reuniones</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-blue-500 text-white p-4">
                        <h3 class="font-semibold">Martes 10 Sept</h3>
                        <p class="text-blue-100">19:00 hs</p>
                    </div>
                    <div class="p-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Inglés Principiantes</h4>
                        <p class="text-gray-600 mb-4">Café Central - Av. San Martín 250</p>
                        <button class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition-colors">
                            Confirmar Asistencia
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-green-500 text-white p-4">
                        <h3 class="font-semibold">Jueves 12 Sept</h3>
                        <p class="text-green-100">20:00 hs</p>
                    </div>
                    <div class="p-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Inglés Avanzado</h4>
                        <p class="text-gray-600 mb-4">Bar El Encuentro - Belgrano 180</p>
                        <button class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition-colors">
                            Confirmar Asistencia
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl shadow-lg overflow-hidden card-hover">
                    <div class="bg-purple-500 text-white p-4">
                        <h3 class="font-semibold">Sábado 14 Sept</h3>
                        <p class="text-purple-100">18:00 hs</p>
                    </div>
                    <div class="p-6">
                        <h4 class="font-semibold text-gray-800 mb-2">Intercambio Cultural</h4>
                        <p class="text-gray-600 mb-4">Pizzería La Toscana - Mitre 340</p>
                        <button class="w-full bg-purple-500 text-white py-2 rounded-lg hover:bg-purple-600 transition-colors">
                            Confirmar Asistencia
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section id="sobre-nosotros" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">Sobre Nosotros</h2>
                <p class="text-xl text-gray-600">Conectando personas a través de los idiomas</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-6">Nuestra Historia</h3>
                    <div class="space-y-4 text-gray-600">
                        <p>
                            Comenzamos en 2020 como un pequeño grupo de amigos que se reunía para practicar inglés en un café de Monte Grande. Lo que empezó como una necesidad personal se convirtió en una comunidad vibrante de más de 200 miembros activos.
                        </p>
                        <p>
                            Hoy organizamos eventos regulares en diferentes idiomas, hemos creado lazos de amistad duraderos y hemos ayudado a decenas de personas a conseguir trabajos mejor remunerados gracias a sus habilidades lingüísticas mejoradas.
                        </p>
                        <p>
                            Nuestro enfoque es simple: crear un ambiente inclusivo donde el aprendizaje sucede naturalmente a través de la conversación y la amistad.
                        </p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-indigo-100 to-purple-100 rounded-xl p-8">
                    <div class="grid grid-cols-2 gap-6 text-center">
                        <div>
                            <div class="text-3xl font-bold text-indigo-600">200+</div>
                            <div class="text-gray-600">Miembros Activos</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-purple-600">150+</div>
                            <div class="text-gray-600">Eventos Realizados</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-teal-600">8</div>
                            <div class="text-gray-600">Idiomas Practicados</div>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-orange-600">12</div>
                            <div class="text-gray-600">Ubicaciones Diferentes</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contacto" class="py-16 gradient-bg text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">¡Únete a Nosotros!</h2>
                <p class="text-xl text-gray-200">Da el primer paso hacia la fluidez conversacional</p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-semibold mb-6">Cómo Participar</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="bg-yellow-400 text-gray-900 rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">1</div>
                            <div>
                                <h4 class="font-semibold mb-1">Únete al Grupo de WhatsApp</h4>
                                <p class="text-gray-200">Te enviaremos información sobre próximos eventos y recordatorios</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-yellow-400 text-gray-900 rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">2</div>
                            <div>
                                <h4 class="font-semibold mb-1">Elige tu Primer Evento</h4>
                                <p class="text-gray-200">Selecciona un evento acorde a tu nivel e idioma de interés</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-yellow-400 text-gray-900 rounded-full w-8 h-8 flex items-center justify-center font-bold mr-4 flex-shrink-0">3</div>
                            <div>
                                <h4 class="font-semibold mb-1">¡Ven y Disfruta!</h4>
                                <p class="text-gray-200">Solo trae ganas de aprender y conocer gente nueva</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white bg-opacity-10 backdrop-blur rounded-xl p-8">
                    <h3 class="text-2xl font-semibold mb-6">Contactanos</h3>
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                            <span>info@idiomasmg.com.ar</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7 2a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V4a2 2 0 00-2-2H7zm3 14a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"></path>
                            </svg>
                            <span>+54 9 11 2345-6789</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            <span>Monte Grande, Buenos Aires</span>
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <button class="w-full bg-yellow-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition-colors flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                            </svg>
                            Únirse al WhatsApp
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">🗣️ Idiomas MG</h3>
                    <p class="text-gray-400">Conectando personas a través de los idiomas en Monte Grande desde 2020.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Enlaces Rápidos</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#inicio" class="hover:text-white transition-colors">Inicio</a></li>
                        <li><a href="#eventos" class="hover:text-white transition-colors">Eventos</a></li>
                        <li><a href="#sobre-nosotros" class="hover:text-white transition-colors">Sobre Nosotros</a></li>
                        <li><a href="#contacto" class="hover:text-white transition-colors">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Síguenos</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">Instagram</span>
                            📸
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">Facebook</span>
                            📘
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors">
                            <span class="sr-only">WhatsApp</span>
                            💬
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 Idiomas MG. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle
        const mobileMenuButton = document.querySelector('.mobile-menu-button');
        const nav = document.querySelector('nav');
        
        // Add mobile menu functionality if needed
        mobileMenuButton.addEventListener('click', function() {
            // Toggle mobile menu logic here
            console.log('Mobile menu clicked');
        });

        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('bg-white', 'shadow-lg');
            } else {
                nav.classList.remove('bg-white', 'shadow-lg');
            }
        });
    </script>

</body>
</html>