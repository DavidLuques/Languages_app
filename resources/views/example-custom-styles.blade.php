<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo CSS Personalizado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- CSS personalizado en línea -->
    <style>
        /* Estilos específicos para esta página */
        .hero-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 60vh;
            position: relative;
            overflow: hidden;
        }
        
        .hero-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }
        
        .floating-card {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .glow-effect {
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
            transition: box-shadow 0.3s ease;
        }
        
        .glow-effect:hover {
            box-shadow: 0 0 30px rgba(102, 126, 234, 0.5);
        }
        
        /* Estilos para modo oscuro */
        @media (prefers-color-scheme: dark) {
            .hero-custom {
                background: linear-gradient(135deg, #1a202c 0%, #2d3748 100%);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    
    <!-- Hero Section con CSS personalizado -->
    <section class="hero-custom text-white flex items-center justify-center">
        <div class="text-center relative z-10">
            <h1 class="text-5xl font-bold mb-6 floating-card">
                CSS Personalizado
            </h1>
            <p class="text-xl mb-8 text-gray-200">
                Ejemplo de estilos personalizados en Laravel
            </p>
            <button class="bg-yellow-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-yellow-300 transition-colors glow-effect">
                ¡Comenzar!
            </button>
        </div>
    </section>
    
    <!-- Contenido principal -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div class="custom-card hover-lift">
                    <div class="icon-wrapper mb-4">🚀</div>
                    <h3 class="text-xl font-semibold mb-2">Rápido</h3>
                    <p class="text-gray-600">Desarrollo veloz con CSS personalizado</p>
                </div>
                
                <div class="custom-card hover-lift">
                    <div class="icon-wrapper mb-4">🎨</div>
                    <h3 class="text-xl font-semibold mb-2">Personalizable</h3>
                    <p class="text-gray-600">Totalmente adaptable a tus necesidades</p>
                </div>
                
                <div class="custom-card hover-lift">
                    <div class="icon-wrapper mb-4">⚡</div>
                    <h3 class="text-xl font-semibold mb-2">Eficiente</h3>
                    <p class="text-gray-600">Optimizado para el mejor rendimiento</p>
                </div>
            </div>
        </div>
    </section>
    
</body>
</html> 