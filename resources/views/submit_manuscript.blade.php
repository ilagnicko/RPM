<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Manuscript | IRJIEST</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'batstate-red': '#800000',
                        'batstate-gold': '#FFD700',
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-gray-800">

    <header class="bg-batstate-red text-white fixed top-0 left-0 right-0 z-50 shadow-lg h-[75px]">
        <div class="h-full px-8 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-11 h-11 bg-white rounded-xl flex items-center justify-center p-1">
                       <img src="https://www.nutritionmasterclass.com.ph/sites/default/files/2023-03/Batangas%20State%20University.jpg" alt="Logo" class="h-full w-full object-contain">
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight">IRJIEST</span>
                </div>
                <div class="w-px h-8 bg-white/20"></div>
                <h1 class="text-xs font-bold tracking-[0.2em] uppercase opacity-80">Author Portal</h1>
            </div>

            <div class="flex items-center gap-6">
                <div class="relative p-2 hover:bg-white/10 rounded-lg cursor-pointer transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <div @click="open = !open" class="flex items-center gap-3 cursor-pointer group bg-white/10 p-1.5 pr-4 rounded-full hover:bg-white/20 transition-all">
                        <div class="w-9 h-9 bg-white rounded-full border-2 border-white/30 overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name=Author&background=fff&color=800000" alt="Profile">
                        </div>
                        <span class="text-sm font-bold uppercase tracking-wide">Author Profile</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    <div x-show="open" @click.away="open = false" class="absolute top-full right-0 mt-3 w-48 bg-white rounded-xl shadow-2xl py-2 text-gray-700 border border-gray-100">
                        <a href="#" class="block px-4 py-2 text-sm font-bold hover:bg-slate-50">Profile Settings</a>
                        <hr class="my-1 border-gray-100">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold hover:bg-red-50 text-red-600">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="flex mt-[75px] min-h-[calc(100vh-75px)]">
        <aside class="w-[280px] bg-white border-r border-gray-200 fixed h-full overflow-y-auto z-40">
            <nav class="p-6">
                <div class="mb-8">
                    <div class="space-y-1">
                        <a href="/author" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                            My Dashboard
                        </a>
                        <a href="/submit-manuscript" class="flex items-center gap-4 px-4 py-3 text-batstate-red bg-red-50 rounded-2xl font-bold border-r-4 border-batstate-red">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Submit Manuscript
                        </a>
                    </div>
                </div>

                <div class="mb-8">
                    <div class="flex items-center gap-3 px-4 mb-4">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Manuscripts</span>
                        <div class="w-full h-px bg-gray-100"></div>
                    </div>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Active Submissions
                        </a>
                        <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Published Articles
                        </a>
                        <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Archived / Declined
                        </a>
                    </div>
                </div>

                <div class="mb-8">
                    <div class="flex items-center gap-3 px-4 mb-4">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Support</span>
                        <div class="w-full h-px bg-gray-100"></div>
                    </div>
                    <div class="space-y-1">
                        <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            Author Guidelines
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <main class="flex-1 ml-[280px] p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Submit New Manuscript</h2>
                <p class="text-gray-500 mt-1 font-medium">Fill out the form below to submit your research article for review.</p>
            </div>

            <!-- SUCCESS/ERROR MESSAGES -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-600 rounded-md">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-600 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <p class="font-bold text-green-800 text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-600 rounded-md">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-red-600 mr-3 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <div class="flex-1">
                            <p class="font-bold text-red-800 text-sm mb-2">Please fix the following errors:</p>
                            <ul class="list-disc list-inside text-red-700 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] border border-gray-200 shadow-sm p-8">
                <form action="/submit-manuscript" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    <!-- MANUSCRIPT TITLE -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Manuscript Title</label>
                        <input 
                            type="text" 
                            name="title" 
                            value="{{ old('title') }}"
                            placeholder="Enter your research article title" 
                            required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-batstate-red focus:ring-2 focus:ring-batstate-red/20 outline-none transition text-base font-medium"
                        >
                    </div>

                    <!-- ABSTRACT -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Abstract</label>
                        <textarea 
                            name="abstract" 
                            rows="8" 
                            placeholder="Provide a concise summary of your research (200-300 words)" 
                            required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-batstate-red focus:ring-2 focus:ring-batstate-red/20 outline-none transition text-base resize-none"
                        >{{ old('abstract') }}</textarea>
                        <p class="text-xs text-gray-400 mt-2 font-medium">Recommended: 200-300 words</p>
                    </div>

                    <!-- KEYWORDS -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Keywords</label>
                        <input 
                            type="text" 
                            name="keywords" 
                            value="{{ old('keywords') }}"
                            placeholder="e.g., Machine Learning, Data Science, Artificial Intelligence" 
                            required 
                            class="w-full px-5 py-4 border-2 border-gray-200 rounded-xl focus:border-batstate-red focus:ring-2 focus:ring-batstate-red/20 outline-none transition text-base"
                        >
                        <p class="text-xs text-gray-400 mt-2 font-medium">Separate keywords with commas (minimum 3, maximum 6)</p>
                    </div>

                    <!-- FILE UPLOAD -->
                    <div>
                        <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-3">Upload Manuscript File</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-batstate-red transition-colors cursor-pointer bg-gray-50 hover:bg-red-50/30">
                            <input 
                                type="file" 
                                name="manuscript_file" 
                                accept=".pdf,.doc,.docx" 
                                required 
                                class="hidden" 
                                id="file-upload"
                                onchange="document.getElementById('file-name').textContent = this.files[0]?.name || 'No file chosen'"
                            >
                            <label for="file-upload" class="cursor-pointer">
                                <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="text-sm font-bold text-gray-700 mb-1">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-500">PDF, DOC, or DOCX (Max file size: 10MB)</p>
                                <p id="file-name" class="text-xs font-bold text-batstate-red mt-3">No file chosen</p>
                            </label>
                        </div>
                    </div>

                    <!-- SUBMIT BUTTONS -->
                    <div class="flex gap-4 pt-6 border-t border-gray-200">
                        <button 
                            type="submit" 
                            class="flex-1 bg-batstate-red text-white py-4 rounded-xl font-black uppercase text-sm tracking-widest hover:bg-red-900 transition-all shadow-lg hover:shadow-xl active:scale-[0.98]"
                        >
                            Submit Manuscript
                        </button>
                        <a 
                            href="/author" 
                            class="px-8 py-4 border-2 border-gray-200 text-gray-700 rounded-xl font-black uppercase text-sm tracking-widest hover:border-gray-400 hover:bg-gray-50 transition-all"
                        >
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>