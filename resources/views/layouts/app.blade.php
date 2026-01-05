<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', __('message.site_title'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important
        }
    </style>
</head>

<body x-data="appState()" :class="darkMode ? 'bg-gray-900' : 'bg-gray-50'" x-cloak>
    @include('vendor.easy-locale.switcher')
    {{-- Locale switcher removed (easy-locale not loaded) --}}
    <header :class="darkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'" class="shadow-md border-b sticky top-0 z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" :class="darkMode ? 'text-white' : 'text-gray-900'"
                        class="text-2xl font-bold">
                        {{ __('message.site_title') }}
                    </a>
                    <div class="hidden md:flex space-x-6">
                        <a href="{{ route('news.index') }}"
                            :class="darkMode ? 'text-gray-300 hover:text-white' : 'text-gray-700 hover:text-blue-600'"
                            class="transition">{{ __('news.title') }}</a>
                        <a href="{{ route('about') }}"
                            :class="darkMode ? 'text-gray-300 hover:text-white' : 'text-gray-700 hover:text-blue-600'"
                            class="transition">{{ __('pages.about') }}</a>
                        <a href="{{ route('contact') }}"
                            :class="darkMode ? 'text-gray-300 hover:text-white' : 'text-gray-700 hover:text-blue-600'"
                            class="transition">{{ __('pages.contact') }}</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button @click="darkMode = !darkMode"
                        :class="darkMode ? 'bg-gray-700 text-yellow-400' : 'bg-gray-200 text-gray-700'"
                        class="p-2 rounded-lg transition">
                        <span x-show="!darkMode">🌙</span>
                        <span x-show="darkMode">☀️</span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer :class="darkMode ? 'bg-gray-900 text-gray-400' : 'bg-gray-800 text-gray-300'" class="py-12 mt-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">{{ __('message.about_us') }}</h3>
                    <p class="text-sm">{{ __('message.footer_about') }}</p>
                </div>
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">{{ __('message.quick_links') }}</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('news.index') }}"
                                class="hover:text-white transition">{{ __('news.title') }}</a></li>
                        <li><a href="{{ route('contact') }}"
                                class="hover:text-white transition">{{ __('pages.contact') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('message.privacy') }}</a></li>
                        <li><a href="#" class="hover:text-white transition">{{ __('message.terms') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">{{ __('message.categories_label') }}</h3>
                    <ul class="space-y-2 text-sm">
                        <template x-for="category in translations[locale].categories.slice(0, 4)"
                            :key="category">
                            <li><a href="#" class="hover:text-white transition" x-text="category"></a></li>
                        </template>
                    </ul>
                </div>
                <div>
                    <h3 class="text-white text-lg font-bold mb-4">{{ __('message.follow_us') }}</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="hover:text-white transition">Facebook</a>
                        <a href="#" class="hover:text-white transition">Twitter</a>
                        <a href="#" class="hover:text-white transition">Instagram</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
                <p>&copy; {{ date('Y') }} {{ __('message.site_title') }}. {{ __('message.rights_reserved') }}</p>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <script>
        function appState() {
            return {
                darkMode: false,
                locale: '{{ app()->getLocale() }}',
                translations: {
                    en: {
                        site_title: 'Global News Portal',
                        breaking_news: 'Breaking News',
                        latest_news: 'Latest News',
                        categories: ['Technology', 'Sports', 'Business', 'Entertainment', 'Health', 'Science'],
                        categories_label: 'Categories',
                        hero_title: 'Major Tech Conference Announces Revolutionary AI Breakthrough',
                        hero_description: 'Industry leaders gather to discuss the future of artificial intelligence and its impact on society',
                        news1_title: 'AI Revolution Transforms Software Development',
                        news1_excerpt: 'New AI tools are changing how developers write and debug code, increasing productivity by 40%.',
                        news2_title: 'International Cricket Championship Finals Begin',
                        news2_excerpt: 'Teams from 12 countries compete in the most anticipated sporting event of the year.',
                        news3_title: 'Global Markets Show Strong Growth',
                        news3_excerpt: 'Stock markets reach new heights as economic indicators point to sustained recovery.',
                        news4_title: 'Film Festival Showcases Independent Cinema',
                        news4_excerpt: 'Emerging filmmakers present innovative storytelling at this year\'s international festival.',
                        news5_title: 'Breakthrough in Cancer Research Announced',
                        news5_excerpt: 'Scientists discover new treatment method showing promising results in clinical trials.',
                        news6_title: 'Space Mission Discovers Potential Habitable Exoplanet',
                        news6_excerpt: 'NASA telescope identifies Earth-like planet in nearby star system with water signatures.',
                        read_more: 'Read More →',
                        hours_ago: 'hours ago',
                        day_ago: 'day ago',
                        newsletter_title: 'Subscribe to Our Newsletter',
                        newsletter_description: 'Get the latest news delivered directly to your inbox',
                        email_placeholder: 'Enter your email',
                        subscribe_button: 'Subscribe',
                        about_us: 'About Us',
                        footer_about: 'Your trusted source for global news and breaking stories from around the world.',
                        quick_links: 'Quick Links',
                        contact: 'Contact',
                        privacy: 'Privacy Policy',
                        terms: 'Terms of Service',
                        follow_us: 'Follow Us',
                        rights_reserved: 'All rights reserved.'
                    },
                    np: {
                        site_title: 'विश्वव्यापी समाचार पोर्टल',
                        breaking_news: 'ताजा समाचार',
                        latest_news: 'नवीनतम समाचार',
                        categories: ['प्रविधि', 'खेलकुद', 'व्यापार', 'मनोरञ्जन', 'स्वास्थ्य', 'विज्ञान'],
                        categories_label: 'श्रेणीहरू',
                        hero_title: 'प्रमुख प्रविधि सम्मेलनले क्रान्तिकारी एआई सफलता घोषणा गर्यो',
                        hero_description: 'उद्योग नेताहरू कृत्रिम बुद्धिमत्ताको भविष्य र समाजमा यसको प्रभावबारे छलफल गर्न भेला हुन्छन्',
                        news1_title: 'एआई क्रान्तिले सफ्टवेयर विकासलाई रूपान्तरण गर्दै',
                        news1_excerpt: 'नयाँ एआई उपकरणहरूले विकासकर्ताहरूले कोड लेख्ने र डिबग गर्ने तरिका परिवर्तन गर्दै, उत्पादकता ४०% बढाउँदै।',
                        news2_title: 'अन्तर्राष्ट्रिय क्रिकेट च्याम्पियनसिप फाइनल सुरु',
                        news2_excerpt: '१२ देशका टोलीहरू वर्षको सबैभन्दा प्रतीक्षित खेल प्रतियोगितामा प्रतिस्पर्धा गर्दैछन्।',
                        news3_title: 'विश्वव्यापी बजारले बलियो वृद्धि देखाउँदै',
                        news3_excerpt: 'आर्थिक सूचकहरूले दिगो पुनर्प्राप्तिलाई संकेत गर्दा शेयर बजारहरू नयाँ उचाइमा पुग्छन्।',
                        news4_title: 'चलचित्र महोत्सवले स्वतन्त्र सिनेमा प्रदर्शन गर्दै',
                        news4_excerpt: 'उदीयमान फिल्म निर्माताहरूले यस वर्षको अन्तर्राष्ट्रिय महोत्सवमा नवीन कथा सुनाउने प्रस्तुत गर्छन्।',
                        news5_title: 'क्यान्सर अनुसन्धानमा सफलता घोषणा',
                        news5_excerpt: 'वैज्ञानिकहरूले क्लिनिकल परीक्षणमा आशाजनक परिणाम देखाउने नयाँ उपचार विधि पत्ता लगाए।',
                        news6_title: 'अन्तरिक्ष मिसनले सम्भावित बसोबास योग्य बाह्य ग्रह पत्ता लगाउँछ',
                        news6_excerpt: 'नासा टेलिस्कोपले नजिकैको तारा प्रणालीमा पानीको संकेत सहित पृथ्वी जस्तो ग्रह पहिचान गर्छ।',
                        read_more: 'थप पढ्नुहोस् →',
                        hours_ago: 'घण्टा अघि',
                        day_ago: 'दिन अघि',
                        newsletter_title: 'हाम्रो न्यूजलेटर सदस्यता लिनुहोस्',
                        newsletter_description: 'नवीनतम समाचारहरू सीधा आफ्नो इनबक्समा प्राप्त गर्नुहोस्',
                        email_placeholder: 'आफ्नो इमेल प्रविष्ट गर्नुहोस्',
                        subscribe_button: 'सदस्यता लिनुहोस्',
                        about_us: 'हाम्रो बारेमा',
                        footer_about: 'विश्वभरबाट समाचार र ताजा घटनाहरूको लागि तपाईंको विश्वसनीय स्रोत।',
                        quick_links: 'द्रुत लिङ्कहरू',
                        contact: 'सम्पर्क',
                        privacy: 'गोपनीयता नीति',
                        terms: 'सेवा सर्तहरू',
                        follow_us: 'हामीलाई फलो गर्नुहोस्',
                        rights_reserved: 'सबै अधिकार सुरक्षित।'
                    },
                    es: {
                        site_title: 'Portal de Noticias Global',
                        breaking_news: 'Última Hora',
                        latest_news: 'Últimas Noticias',
                        categories: ['Tecnología', 'Deportes', 'Negocios', 'Entretenimiento', 'Salud', 'Ciencia'],
                        categories_label: 'Categorías',
                        hero_title: 'Gran Conferencia Tecnológica Anuncia Avance Revolucionario en IA',
                        hero_description: 'Líderes de la industria se reúnen para discutir el futuro de la inteligencia artificial y su impacto en la sociedad',
                        news1_title: 'La Revolución de IA Transforma el Desarrollo de Software',
                        news1_excerpt: 'Las nuevas herramientas de IA están cambiando la forma en que los desarrolladores escriben y depuran código, aumentando la productividad en un 40%.',
                        news2_title: 'Comienzan las Finales del Campeonato Internacional de Cricket',
                        news2_excerpt: 'Equipos de 12 países compiten en el evento deportivo más anticipado del año.',
                        news3_title: 'Los Mercados Globales Muestran un Fuerte Crecimiento',
                        news3_excerpt: 'Los mercados de valores alcanzan nuevas alturas mientras los indicadores económicos apuntan a una recuperación sostenida.',
                        news4_title: 'Festival de Cine Presenta Cine Independiente',
                        news4_excerpt: 'Cineastas emergentes presentan narrativas innovadoras en el festival internacional de este año.',
                        news5_title: 'Anuncian Avance en la Investigación del Cáncer',
                        news5_excerpt: 'Los científicos descubren un nuevo método de tratamiento que muestra resultados prometedores en ensayos clínicos.',
                        news6_title: 'Misión Espacial Descubre Posible Exoplaneta Habitable',
                        news6_excerpt: 'El telescopio de la NASA identifica un planeta similar a la Tierra en un sistema estelar cercano con señales de agua.',
                        read_more: 'Leer Más →',
                        hours_ago: 'horas atrás',
                        day_ago: 'día atrás',
                        newsletter_title: 'Suscríbete a Nuestro Newsletter',
                        newsletter_description: 'Recibe las últimas noticias directamente en tu bandeja de entrada',
                        email_placeholder: 'Ingresa tu correo electrónico',
                        subscribe_button: 'Suscribirse',
                        about_us: 'Sobre Nosotros',
                        footer_about: 'Tu fuente confiable para noticias globales e historias de última hora de todo el mundo.',
                        quick_links: 'Enlaces Rápidos',
                        contact: 'Contacto',
                        privacy: 'Política de Privacidad',
                        terms: 'Términos de Servicio',
                        follow_us: 'Síguenos',
                        rights_reserved: 'Todos los derechos reservados.'
                    }
                }
            }
        }
    </script>
</body>

</html>
