<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | IRJIEST</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Solid Maroon Gradient para sa Page Header */
        .header-gradient {
            background: linear-gradient(135deg, #991b1b 0%, #450a0a 100%);
        }
    </style>
</head>
<body class="bg-slate-50 text-gray-900 font-sans">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            
            <div class="flex items-center space-x-3">
                <img src="https://www.nutritionmasterclass.com.ph/sites/default/files/2023-03/Batangas%20State%20University.jpg" 
                     alt="Batangas State University" 
                     class="h-14 w-14 object-contain">
                <a href="/" class="text-2xl font-bold tracking-tight text-red-800">IRJIEST</a>
            </div>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="text-slate-700 hover:text-red-800 transition font-medium">Home</a>

                <a href="keyfeatures" class="text-slate-700 hover:text-red-800 transition font-medium">Key Features</a>

                 <a href="about_page" class="text-slate-700 hover:text-red-800 transition font-medium">About</a>
                 
                <a href="" class="text-slate-700 hover:text-red-800 transition font-medium">Guidelines</a>

                
                @guest
                    <a href="/login" class="text-slate-700 hover:text-red-800 transition font-medium">Login</a>
                    <a href="/register" class="bg-red-800 text-white px-6 py-2.5 rounded-lg hover:bg-red-900 transition shadow-md font-medium">Register</a>
                @else
                    <a href="/dashboard" class="text-slate-700 hover:text-red-800 transition font-medium">Dashboard</a>
                @endguest
            </div>

            <div class="md:hidden flex items-center">
                <button class="text-slate-700 hover:text-red-800 focus:outline-none">
                   <i class="fas fa-bars text-2xl"></i>
                </button>
           </div>
        </div>
    </nav>

    <header class="header-gradient text-white py-24 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-6 leading-tight uppercase tracking-tight drop-shadow-sm">
                About the Journal
            </h1>
            <div class="w-24 h-1 bg-red-500 mx-auto mb-6"></div>
            <p class="text-lg opacity-90 max-w-2xl mx-auto font-light leading-relaxed">
                International Research Journal of Innovations in Engineering & Science (IRJIEST)
            </p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-16 px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <div class="lg:col-span-8">
                <section class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 mb-12">
                    <h2 class="text-3xl font-bold text-slate-800 mb-8 flex items-center">
                        <span class="w-2 h-10 bg-red-800 mr-5 rounded-full"></span>
                        Overview
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        The <strong>International Research Journal of Innovations in Engineering & Science (IRJIEST)</strong> is a peer-reviewed open-access journal. Established to bridge the gap between academic research and industrial applications.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed">
                        Our journal is managed by <strong>Batangas State University</strong>, ensuring that all published works undergo a rigorous double-blind peer-review process.
                    </p>
                </section>

                <section>
                    <h2 class="text-2xl font-bold text-slate-800 mb-6 px-2">Disciplines Covered</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php
                            $topics = [
                                'Artificial Intelligence', 'Automation and Control', 'Cyber Security',
                                'Data Analytics', 'Electronics and Embedded Systems', 'Energy and Environment',
                                'Information & Communications Tech', 'Manufacturing Engineering', 'Materials Science'
                            ];
                        @endphp

                        @foreach($topics as $topic)
                        <div class="bg-white p-4 rounded-xl border-l-4 border-red-800 shadow-sm hover:shadow-md transition flex items-center">
                            <i class="fas fa-check-circle text-red-800 mr-3"></i>
                            <span class="text-sm font-semibold text-slate-700">{{ $topic }}</span>
                        </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="lg:col-span-4 space-y-8">
                <div class="bg-slate-900 text-white p-8 rounded-2xl shadow-xl border border-slate-800">
                    <h3 class="text-red-400 font-bold text-xs uppercase mb-6 tracking-widest">Journal Status</h3>
                    <div class="space-y-6">
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">ISSN (Online)</p>
                            <p class="text-2xl font-mono font-bold text-white tracking-wider">2543-XXXX</p>
                        </div>
                        <div class="pt-4 border-t border-slate-800">
                            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Frequency</p>
                            <p class="text-xl font-semibold text-white">Bi-Annual</p>
                        </div>
                        <div class="pt-4 border-t border-slate-800">
                            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Access Type</p>
                            <span class="bg-green-600 text-white text-xs px-2 py-1 rounded font-bold">OPEN ACCESS</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <footer class="bg-slate-900 text-white py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-slate-400 text-sm">
                &copy; {{ date('Y') }} International Research Journal of Innovations in Engineering & Science.
            </p>
            <p class="mt-2 text-xs text-slate-500">
                Published by <span class="text-red-400 font-semibold">Batangas State University</span>
            </p>
        </div>
    </footer>

</body>
</html>