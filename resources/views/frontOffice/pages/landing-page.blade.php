<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plateforme de Postulation d'Offres d'Enquête - INSTAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-blue': '#1e40af',
                        'secondary-blue': '#3b82f6',
                        'light-blue': '#dbeafe',
                        'primary-green': '#059669',
                        'secondary-green': '#10b981',
                        'light-green': '#d1fae5',
                    },
                    animation: {
                        'fade-in-up': 'fadeInUp 0.6s ease-out',
                        'fade-in-down': 'fadeInDown 0.6s ease-out',
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        fadeInDown: {
                            '0%': { opacity: '0', transform: 'translateY(-20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        },
                        pulseSoft: {
                            '0%, 100%': { opacity: '1' },
                            '50%': { opacity: '0.8' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .hero-bg {
            background-image: linear-gradient(rgba(30, 64, 175, 0.7), rgba(5, 150, 105, 0.7)), 
                              url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        
        .page-transition {
            transition: opacity 0.3s ease-in-out;
        }
        
        .active-nav {
            background:rgba(102, 145, 227, 0.49);
            border-radius: 8px;
            padding: 4px 12px;
        }
        
        .mobile-menu {
            transition: all 0.3s ease-in-out;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-light-blue to-light-green min-h-screen">
    <div id="app">
       <!-- Header -->
        <header class="bg-white text-white shadow-lg sticky top-0 z-50 transition-all duration-500"
                :class="{'py-2': isScrolled, 'py-4': !isScrolled}">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center">
                    <div class="flex-shrink-0 pl-4 transition-all duration-500" 
                        :class="{'h-12': isScrolled, 'h-16': !isScrolled}">
                        <img src="{{ asset('img/instat-logo.png') }}" alt="logo" class="h-full cursor-pointer transition-all duration-500" />
                    </div>
                    
                    <!-- Desktop Navigation -->
                    <nav class="hidden md:block">
                        <ul class="flex space-x-6 transition-all duration-500"
                            :class="{'text-sm': isScrolled, 'text-base': !isScrolled}">
                            <li>
                                <a href="#accueil" 
                                @click="navigateTo('accueil')" 
                                :class="{'active-nav': currentPage === 'accueil'}"
                                class="hover:underline transition-all text-black duration-300 py-2 px-3">
                                    Accueil
                                </a>
                            </li>
                            <li>
                                <a href="#a-propos" 
                                @click="navigateTo('a-propos')" 
                                :class="{'active-nav': currentPage === 'a-propos'}"
                                class="hover:underline transition-all text-black duration-300 py-2 px-3">
                                    À propos
                                </a>
                            </li>
                            <li>
                                <a href="#faq" 
                                @click="navigateTo('faq')" 
                                :class="{'active-nav': currentPage === 'faq'}"
                                class="hover:underline transition-all text-black duration-300 py-2 px-3">
                                    FAQ
                                </a>
                            </li>
                            <li>
                                <a href="#contact" 
                                @click="navigateTo('contact')" 
                                :class="{'active-nav': currentPage === 'contact'}"
                                class="hover:underline text-black transition-all duration-300 py-2 px-3">
                                    Contact
                                </a>
                            </li>
                        </ul>
                    </nav>
                    
                    <!-- Mobile Menu Button -->
                    <button @click="toggleMobileMenu" class="md:hidden text-2xl transition-all duration-500"
                            :class="{'text-xl': isScrolled, 'text-2xl': !isScrolled}">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                
                <!-- Mobile Navigation -->
                <div v-if="mobileMenuOpen" class="mobile-menu md:hidden mt-4 bg-primary-blue rounded-lg p-4">
                    <ul class="space-y-3">
                        <li>
                            <a href="#accueil" 
                            @click="navigateTo('accueil')" 
                            :class="{'active-nav': currentPage === 'accueil'}"
                            class="block hover:underline transition-all duration-300 py-2 px-3">
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="#a-propos" 
                            @click="navigateTo('a-propos')" 
                            :class="{'active-nav': currentPage === 'a-propos'}"
                            class="block hover:underline transition-all duration-300 py-2 px-3">
                                À propos
                            </a>
                        </li>
                        <li>
                            <a href="#faq" 
                            @click="navigateTo('faq')" 
                            :class="{'active-nav': currentPage === 'faq'}"
                            class="block hover:underline transition-all duration-300 py-2 px-3">
                                FAQ
                            </a>
                        </li>
                        <li>
                            <a href="#contact" 
                            @click="navigateTo('contact')" 
                            :class="{'active-nav': currentPage === 'contact'}"
                            class="block hover:underline transition-all duration-300 py-2 px-3">
                                Contact
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main>
            <!-- Accueil Page -->
            <div v-if="currentPage === 'accueil'" class="page-transition">
                <!-- Hero Section -->
                <section class="hero-bg py-20 md:py-32 text-white min-h-[70vh] flex items-center">
                    <div class="container mx-auto px-4">
                        <div class="max-w-4xl mx-auto text-center animate-fade-in-down">
                            <h2 class="text-4xl md:text-6xl font-bold mb-8  !leading-[1.5]">
                                Rejoignez notre réseau  <br /> d'enquêteurs
                            </h2>
                            <p class="text-xl md:text-2xl mb-12 max-w-2xl mx-auto leading-relaxed">
                                Participez à des enquêtes nationales et contribuez à la collecte de données essentielles pour le développement de Madagascar.
                            </p>
                            <div class="flex flex-col sm:flex-row justify-center gap-6">
                                <!-- <a href="#features" 
                                @click="navigateTo('features')" 
                                class="bg-primary-green hover:bg-secondary-green text-white font-semibold py-4 px-10 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 text-lg">
                                    Découvrir la plateforme
                                </a> -->
                                <a href="/login" class="hover:text-black border hover:bg-white text-white font-semibold py-4 px-10 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 text-lg">
                                    Se connecter
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
                <section id="features" class="py-16 bg-white bg-opacity-80">
                    <div class="container mx-auto px-4">
                        <h2 class="text-3xl font-bold text-center text-gray-400 mb-12 animate-fade-in-up">Pourquoi postuler à nos offres d'enquête ?</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="bg-white rounded-xl shadow-lg p-6 transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary-blue to-secondary-blue rounded-lg flex items-center justify-center mb-4 animate-float">
                                    <i class="fas fa-hand-holding-usd text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Rémunération attractive</h3>
                                <p class="text-gray-600">
                                    Bénéficiez d'une rémunération compétitive pour chaque enquête réalisée, avec des paiements rapides et sécurisés.
                                </p>
                            </div>
                            
                            <!-- Card 2 -->
                            <div class="bg-white rounded-xl shadow-lg p-6  transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 0.1s;">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary-green to-secondary-green rounded-lg flex items-center justify-center mb-4 animate-float" style="animation-delay: 0.5s;">
                                    <i class="fas fa-calendar-alt text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Flexibilité horaire</h3>
                                <p class="text-gray-600">
                                    Travaillez selon vos disponibilités. Choisissez les missions qui correspondent à votre emploi du temps.
                                </p>
                            </div>
                            
                            <!-- Card 3 -->
                            <div class="bg-white rounded-xl shadow-lg p-6 transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 0.2s;">
                                <div class="w-12 h-12 bg-gradient-to-r from-secondary-blue to-primary-blue rounded-lg flex items-center justify-center mb-4 animate-float" style="animation-delay: 1s;">
                                    <i class="fas fa-chart-bar text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Contribuez au développement</h3>
                                <p class="text-gray-600">
                                    Vos enquêtes aident à produire des données statistiques essentielles pour les décisions économiques et sociales.
                                </p>
                            </div>
                            
                            <!-- Card 4 -->
                            <div class="bg-white rounded-xl shadow-lg p-6  transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 0.3s;">
                                <div class="w-12 h-12 bg-gradient-to-r from-secondary-green to-primary-green rounded-lg flex items-center justify-center mb-4 animate-float" style="animation-delay: 1.5s;">
                                    <i class="fas fa-graduation-cap text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Formation complète</h3>
                                <p class="text-gray-600">
                                    Recevez une formation adaptée à chaque type d'enquête et bénéficiez d'un accompagnement tout au long de vos missions.
                                </p>
                            </div>
                            
                            <!-- Card 5 -->
                            <div class="bg-white rounded-xl shadow-lg p-6 transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 0.4s;">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary-blue to-secondary-blue rounded-lg flex items-center justify-center mb-4 animate-float" style="animation-delay: 2s;">
                                    <i class="fas fa-map-marked-alt text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Missions près de chez vous</h3>
                                <p class="text-gray-600">
                                    Des enquêtes disponibles dans toutes les régions de Madagascar. Travaillez dans votre zone géographique préférée.
                                </p>
                            </div>
                            
                            <!-- Card 6 -->
                            <div class="bg-white rounded-xl shadow-lg p-6  transform transition-all duration-500 hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 0.5s;">
                                <div class="w-12 h-12 bg-gradient-to-r from-primary-green to-secondary-green rounded-lg flex items-center justify-center mb-4 animate-float" style="animation-delay: 2.5s;">
                                    <i class="fas fa-users text-white text-xl"></i>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-3">Rejoignez une communauté</h3>
                                <p class="text-gray-600">
                                    Intégrez un réseau d'enquêteurs expérimentés et échangez sur les bonnes pratiques avec vos pairs.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- How It Works Section -->
                <section class="py-16 bg-gradient-to-r from-light-blue to-light-green">
                    <div class="container mx-auto px-4">
                        <h2 class="text-3xl font-bold text-center text-gray-400 mb-12 animate-fade-in-up">Comment ça marche ?</h2>
                        
                        <div class="max-w-4xl mx-auto">
                            <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                                <div class="md:w-1/3 text-center mb-8 md:mb-0 transform transition-all duration-500 hover:scale-105">
                                    <div class="w-20 h-20 bg-primary-blue rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg animate-pulse-soft">1</div>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Inscription</h3>
                                    <p class="text-gray-600">Créez votre compte sur notre plateforme et complétez votre profil.</p>
                                </div>
                                
                                <div class="hidden md:block">
                                    <i class="fas fa-arrow-right text-2xl text-primary-blue animate-pulse"></i>
                                </div>
                                
                                <div class="md:w-1/3 text-center mb-8 md:mb-0 transform transition-all duration-500 hover:scale-105" style="animation-delay: 0.2s;">
                                    <div class="w-20 h-20 bg-primary-green rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg animate-pulse-soft" style="animation-delay: 0.3s;">2</div>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Postulation</h3>
                                    <p class="text-gray-600">Consultez les offres disponibles et postulez à celles qui vous intéressent.</p>
                                </div>
                                
                                <div class="hidden md:block">
                                    <i class="fas fa-arrow-right text-2xl text-primary-green animate-pulse"></i>
                                </div>
                                
                                <div class="md:w-1/3 text-center transform transition-all duration-500 hover:scale-105" style="animation-delay: 0.4s;">
                                    <div class="w-20 h-20 bg-secondary-blue rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4 shadow-lg animate-pulse-soft" style="animation-delay: 0.6s;">3</div>
                                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Mission</h3>
                                    <p class="text-gray-600">Réalisez vos enquêtes et transmettez les données collectées.</p>
                                </div>
                            </div>
                            
                            <div class="text-center mt-8">
                                <a href="/register" class="bg-gradient-to-r from-primary-blue to-primary-green text-white font-semibold py-3 px-8 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 inline-block">
                                    Commencer maintenant
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- CTA Section -->
                <!-- <section class="py-16 bg-white">
                    <div class="container mx-auto px-4">
                        <div class="max-w-4xl mx-auto text-center bg-gradient-to-r from-primary-blue to-primary-green rounded-2xl p-8 md:p-12 shadow-2xl transform transition-all duration-500 hover:shadow-xl">
                            <h2 class="text-3xl font-bold text-white mb-4">Prêt à rejoindre notre équipe d'enquêteurs ?</h2>
                            <p class="text-light-blue text-xl mb-8 max-w-2xl mx-auto">
                                Connectez-vous à votre compte pour accéder aux offres d'enquête et gérer vos missions.
                            </p>
                            <a href="/login" class="bg-white text-primary-blue font-semibold py-3 px-8 rounded-lg shadow-md transition-all duration-300 transform hover:scale-105 inline-block">
                                <i class="fas fa-sign-in-alt mr-2"></i> Se connecter
                            </a>
                        </div>
                    </div>
                </section> -->
            </div>

            <!-- À propos Page -->
            <div v-if="currentPage === 'a-propos'" class="page-transition py-16">
                <div class="container mx-auto px-4">
                    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
                        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">À propos de notre plateforme</h2>
                        
                        <div class="space-y-6 text-gray-600">
                            <p>
                                La plateforme de postulation d'offres d'enquête de l'INSTAT a été conçue pour faciliter 
                                le recrutement d'enquêteurs qualifiés à travers tout Madagascar.
                            </p>
                            
                            <p>
                                Notre mission est de constituer un réseau d'enquêteurs compétents et motivés pour 
                                réaliser des collectes de données statistiques fiables et de qualité, essentielles 
                                pour le développement économique et social du pays.
                            </p>
                            
                            <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Nos valeurs</h3>
                            <ul class="list-disc pl-6 space-y-2">
                                <li>Intégrité et professionnalisme dans la collecte des données</li>
                                <li>Respect de la confidentialité des informations recueillies</li>
                                <li>Équité dans le processus de recrutement et de rémunération</li>
                                <li>Innovation dans les méthodes de collecte et d'analyse</li>
                            </ul>
                            
                            <h3 class="text-xl font-semibold text-gray-800 mt-8 mb-4">Notre équipe</h3>
                            <p>
                                Notre équipe est composée de statisticiens, d'analystes de données et de professionnels 
                                des technologies de l'information travaillant ensemble pour garantir l'excellence de 
                                nos enquêtes nationales.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Page -->
            <div v-if="currentPage === 'faq'" class="page-transition py-16">
                <div class="container mx-auto px-4">
                    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
                        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Foire aux Questions</h2>
                        
                        <div class="space-y-6">
                            <div class="border-b border-gray-200 pb-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Qui peut devenir enquêteur pour l'INSTAT ?</h3>
                                <p class="text-gray-600">
                                    Toute personne résidant à Madagascar, âgée d'au moins 18 ans, possédant un niveau 
                                    d'études secondaires et maîtrisant la langue française peut postuler. Des compétences 
                                    supplémentaires peuvent être requises selon le type d'enquête.
                                </p>
                            </div>
                            
                            <div class="border-b border-gray-200 pb-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Comment se déroule le processus de sélection ?</h3>
                                <p class="text-gray-600">
                                    Après soumission de votre candidature, notre équipe l'étudie et peut vous contacter 
                                    pour un entretien. Les candidats retenus suivent ensuite une formation spécifique à 
                                    l'enquête pour laquelle ils ont été sélectionnés.
                                </p>
                            </div>
                            
                            <div class="border-b border-gray-200 pb-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Quelle est la durée typique d'une mission d'enquête ?</h3>
                                <p class="text-gray-600">
                                    La durée varie selon le type d'enquête. Certaines peuvent durer quelques jours, 
                                    d'autres plusieurs semaines. Toutes les informations concernant la durée et la 
                                    charge de travail sont précisées dans l'offre d'enquête.
                                </p>
                            </div>
                            
                            <div class="border-b border-gray-200 pb-6">
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Comment sont versées les rémunérations ?</h3>
                                <p class="text-gray-600">
                                    Les enquêteurs sont rémunérés après validation des données collectées. Le paiement 
                                    est effectué par virement bancaire ou via un système de mobile money, selon votre 
                                    préférence.
                                </p>
                            </div>
                            
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-2">Puis-je postuler à plusieurs enquêtes simultanément ?</h3>
                                <p class="text-gray-600">
                                    Oui, vous pouvez postuler à plusieurs offres, mais vous ne pourrez être retenu que 
                                    pour une enquête à la fois pour garantir la qualité du travail.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Page -->
            <div v-if="currentPage === 'contact'" class="page-transition py-16">
                <div class="container mx-auto px-4">
                    <div class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg p-8">
                        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Contactez-nous</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-4">Nos coordonnées</h3>
                                
                                <div class="space-y-4 text-gray-600">
                                    <div class="flex items-start">
                                        <i class="fas fa-map-marker-alt text-primary-blue mt-1 mr-3"></i>
                                        <div>
                                            <p class="font-semibold">Adresse</p>
                                            <p>INSTAT - Rue Jules RANAIVO<br>ANOSY, BP 485 Antananarivo 101</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <i class="fas fa-phone text-primary-blue mt-1 mr-3"></i>
                                        <div>
                                            <p class="font-semibold">Téléphone</p>
                                            <p>+261 32 11 086 66</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <i class="fas fa-envelope text-primary-blue mt-1 mr-3"></i>
                                        <div>
                                            <p class="font-semibold">Email</p>
                                            <p>info@instat.mg</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start">
                                        <i class="fas fa-clock text-primary-blue mt-1 mr-3"></i>
                                        <div>
                                            <p class="font-semibold">Horaires d'ouverture</p>
                                            <p>Lundi - Vendredi: 8h00 - 16h00</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <h3 class="text-xl font-semibold text-gray-800 mb-4">Envoyez-nous un message</h3>
                                
                                <form class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-blue focus:border-primary-blue">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                        <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-blue focus:border-primary-blue">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                                        <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-blue focus:border-primary-blue">
                                    </div>
                                    
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                                        <textarea rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-blue focus:border-primary-blue"></textarea>
                                    </div>
                                    
                                    <button type="submit" class="bg-primary-blue hover:bg-secondary-blue text-white font-semibold py-2 px-6 rounded-lg transition-all duration-300">
                                        Envoyer le message
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-4 mt-16">
            <div class="container mx-auto px-4">
                <!-- <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-chart-line text-2xl text-secondary-green"></i>
                            <span class="text-xl font-bold">INSTAT Madagascar</span>
                        </div>
                        <p class="text-gray-400 mt-2">Institut National de la Statistique</p>
                    </div>
                    
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div> -->
                
                <div class=" border-gray-700 mt-6 py-6 text-center text-gray-400">
                    <p>&copy; 2025 INSTAT Madagascar. Tous droits réservés.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        const { createApp, ref, onMounted } = Vue;
        
        createApp({
            setup() {
                 const currentPage = ref('accueil');
                const mobileMenuOpen = ref(false);
                const isScrolled = ref(false);
                
                const navigateTo = (page) => {
                    currentPage.value = page;
                    mobileMenuOpen.value = false;
                    
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                };
                
                const toggleMobileMenu = () => {
                    mobileMenuOpen.value = !mobileMenuOpen.value;
                };
                
                const handleScroll = () => {
                    isScrolled.value = window.scrollY > 50;
                };
                
                onMounted(() => {
                    const hash = window.location.hash.substring(1);
                    if (hash && ['accueil', 'a-propos', 'faq', 'contact', 'features'].includes(hash)) {
                        currentPage.value = hash;
                    }
                    
                    // Add scroll event listener
                    window.addEventListener('scroll', handleScroll);
                    
                    // Animation au défilement
                    const observerOptions = {
                        threshold: 0.1,
                        rootMargin: '0px 0px -50px 0px'
                    };

                    const observer = new IntersectionObserver(function(entries) {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('animate-fade-in-up');
                            }
                        });
                    }, observerOptions);

                    // Observer les éléments à animer
                    document.querySelectorAll('.transform').forEach(el => {
                        observer.observe(el);
                    });
                });
                
                return {
                    currentPage,
                    mobileMenuOpen,
                    isScrolled,
                    navigateTo,
                    toggleMobileMenu
                };
            }
                    }).mount('#app');
    </script>
</body>
</html>