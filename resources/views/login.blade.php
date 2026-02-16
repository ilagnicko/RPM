<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | IRJIEST</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .active-link {
            position: relative;
            color: #991b1b;
        }
        .active-link::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: #991b1b;
        }
    </style>
</head>
<body class="bg-slate-50 font-sans">

    <!-- NAVIGATION BAR - EXACT COPY FROM LANDING PAGE -->
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="https://www.nutritionmasterclass.com.ph/sites/default/files/2023-03/Batangas%20State%20University.jpg" alt="Batangas State University" class="h-14 w-14 object-contain">
                <a href="/" class="text-2xl font-bold tracking-tight text-red-800">IRJIEST</a>
            </div>
           
            <div class="flex items-center space-x-8">
                <a href="/" class="text-slate-700 hover:text-red-800 transition font-medium">Home</a>

                <a href="keyfeatures" class="text-slate-700 hover:text-red-800 transition font-medium">Key Features</a>

                 <a href="about_page" class="text-slate-700 hover:text-red-800 transition font-medium">About</a>
                
                <a href="" class="text-slate-700 hover:text-red-800 transition font-medium">Guidelines</a>

                <a href="/login" class="active-link font-medium">Login</a>
                <a href="/register" class="bg-red-800 text-white px-6 py-2.5 rounded-lg hover:bg-red-900 transition shadow-md font-medium">Register</a>
            </div>
        </div>
    </nav>

    <main class="flex items-center justify-center px-4 pt-16 pb-12">
        <div class="bg-white w-full max-w-[400px] shadow-xl rounded-lg border-t-4 border-red-800 overflow-hidden">
            <div class="p-8">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-slate-800">Welcome Back</h2>
                    <p class="text-slate-500 text-sm mt-2">Please enter your details to sign in.</p>
                </div>

               <form action="/login" method="POST">
    @csrf

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center text-red-800">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-semibold">{{ $errors->first() }}</span>
            </div>
        </div>
    @endif
    
    @if (session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <div class="flex items-center text-red-800">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        </div>
    @endif

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-envelope text-sm"></i>
                            </span>
                            <input type="email" name="email" required 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:border-red-800 focus:ring-1 focus:ring-red-800 outline-none transition text-sm"
                                placeholder="username@email.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                <i class="fas fa-lock text-sm"></i>
                            </span>
                            <input type="password" name="password" required 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-md focus:border-red-800 focus:ring-1 focus:ring-red-800 outline-none transition text-sm"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center text-slate-600 cursor-pointer hover:text-slate-800">
                            <input type="checkbox" class="rounded border-gray-300 text-red-800 focus:ring-red-800">
                            <span class="ml-2">Remember me</span>
                        </label>
                        <a href="#" class="text-red-800 font-semibold hover:underline">Forgot Password?</a>
                    </div>

                    <button type="submit" class="w-full bg-red-800 text-white py-3 rounded-md font-bold hover:bg-red-900 transition duration-300 shadow-md flex justify-center items-center space-x-2">
                        <span>LOG IN</span>
                        <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                    <p class="text-slate-600 text-sm">
                        Don't have an account yet? <br>
                        <a href="/register" class="text-red-800 font-bold hover:underline mt-1 inline-block">Create an Account</a>
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- FOOTER - EXACT COPY FROM LANDING PAGE -->
    <footer class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 mb-8">
                <!-- About Section -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-red-400">About IRJIEST</h4>
                    <p class="text-slate-300 text-sm leading-relaxed mb-4">
                        International Research Journal of Innovations in Engineering & Science is a peer-reviewed, open-access publication by Batangas State University.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="text-slate-400 hover:text-red-400 transition"><i class="fab fa-facebook text-xl"></i></a>
                        <a href="#" class="text-slate-400 hover:text-red-400 transition"><i class="fab fa-twitter text-xl"></i></a>
                        <a href="#" class="text-slate-400 hover:text-red-400 transition"><i class="fab fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-slate-400 hover:text-red-400 transition"><i class="fas fa-envelope text-xl"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-red-400">Quick Links</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Author Guidelines</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Submission Process</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Review Policy</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Ethics & Standards</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Article Processing Charges</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Archives</a></li>
                    </ul>
                </div>

                <!-- Resources -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-red-400">Resources</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="text-slate-300 hover:text-white transition">For Authors</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">For Reviewers</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Editorial Board</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Indexing & Abstracting</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Contact Information -->
                <div>
                    <h4 class="text-lg font-bold mb-4 text-red-400">Contact Us</h4>
                    <ul class="space-y-3 text-sm text-slate-300">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-400 mr-3 mt-1"></i>
                            <span>Batangas State University<br>Rizal Avenue, Batangas City<br>Philippines 4200</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-red-400 mr-3"></i>
                            <span>+63 (43) 980-0385</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-red-400 mr-3"></i>
                            <a href="mailto:irjiest@batstate-u.edu.ph" class="hover:text-white transition">irjiest@batstate-u.edu.ph</a>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-globe text-red-400 mr-3"></i>
                            <a href="#" class="hover:text-white transition">www.irjiest.org</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-slate-700 pt-8 mt-8">
                <div class="flex flex-col md:flex-row justify-between items-center text-sm text-slate-400">
                    <p>&copy; 2026 International Research Journal of Innovations in Engineering & Science. All rights reserved.</p>
                    <p class="mt-2 md:mt-0">Published by <span class="text-red-400 font-semibold">Batangas State University - The National Engineering University</span></p>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>