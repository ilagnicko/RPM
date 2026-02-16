<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Author Dashboard | IRJIEST</title>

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
                        <a href="#" class="flex items-center gap-4 px-4 py-3 text-batstate-red bg-red-50 rounded-2xl font-bold border-r-4 border-batstate-red">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                            My Dashboard
                        </a>
                     <a href="/submit-manuscript" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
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
                <h2 class="text-3xl font-extrabold text-gray-900">Author Overview</h2>
                <p class="text-gray-500 mt-1 font-medium">Track your research and submission progress here.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <div class="group relative bg-gradient-to-br from-red-800 to-red-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 text-white/10 group-hover:text-white/20 transition-all">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black uppercase tracking-widest text-red-100/80 mb-2">My Submissions</div>
                        <div class="text-5xl font-black tracking-tighter">04</div>
                    </div>
                </div>

                <div class="group relative bg-gradient-to-br from-slate-800 to-slate-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 text-white/10 group-hover:text-white/20 transition-all">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black uppercase tracking-widest text-slate-100/80 mb-2">In Review</div>
                        <div class="text-5xl font-black tracking-tighter">02</div>
                    </div>
                </div>

                <div class="group relative bg-gradient-to-br from-emerald-800 to-emerald-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 text-white/10 group-hover:text-white/20 transition-all">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black uppercase tracking-widest text-emerald-100/80 mb-2">Accepted</div>
                        <div class="text-5xl font-black tracking-tighter">01</div>
                    </div>
                </div>

                <div class="group relative bg-gradient-to-br from-indigo-800 to-indigo-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 text-white/10 group-hover:text-white/20 transition-all">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black uppercase tracking-widest text-indigo-100/80 mb-2">New Alerts</div>
                        <div class="text-5xl font-black tracking-tighter">03</div>
                    </div>
                </div>
            </div>

           

            <div class="mt-4 border-t border-gray-100 pt-8">
                <div class="flex items-center gap-3 mb-8">
                    <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Manuscript Actions</h3>
                    <div class="h-px bg-gray-100 flex-1"></div>
                </div>
                
                <div class="flex flex-wrap gap-6">
                    <button class="flex items-center gap-4 bg-batstate-red text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-red-900 transition-all shadow-xl active:scale-95">
                        <svg class="w-4 h-4 text-batstate-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                        New Submission
                    </button>
                    <button class="flex items-center gap-4 bg-gray-900 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-slate-700 transition-all shadow-xl active:scale-95">
                        <svg class="w-4 h-4 text-batstate-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Revise Submission
                    </button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>