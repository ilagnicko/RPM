<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submissions Management - BatStateU</title>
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
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
        .glass-card { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-[280px] bg-white border-r border-gray-200 fixed h-full z-40 overflow-y-auto p-6">
        <div class="flex items-center gap-3 mb-10 px-2">
            <div class="w-10 h-10 bg-batstate-red rounded-xl flex items-center justify-center p-1">
                <img src="https://www.nutritionmasterclass.com.ph/sites/default/files/2023-03/Batangas%20State%20University.jpg" class="h-full object-contain" alt="BSU Logo">
            </div>
            <span class="text-xl font-extrabold text-batstate-red tracking-tight">BatStateU</span>
        </div>

        <nav class="space-y-6">
            <div>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('submissions.index') }}" class="flex items-center gap-4 px-4 py-3 text-batstate-red bg-red-50 rounded-2xl font-bold border-r-4 border-batstate-red">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a2 2 0 00-2 2v8a2 2 0 002 2h6a2 2 0 002-2V6.414L14.586 4H9z"/></svg>
                        Submissions
                    </a>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-3 px-4 mb-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Management</span>
                    <div class="w-full h-px bg-gray-100"></div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('user_roles.index') }}" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Users & Roles
                    </a>
                    <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Review Tools
                    </a>
                </div>
            </div>

            <div>
                <div class="flex items-center gap-3 px-4 mb-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Publishing</span>
                    <div class="w-full h-px bg-gray-100"></div>
                </div>
                <div class="space-y-1">
                    <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Issues
                    </a>
                    <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Settings
                    </a>
                </div>
            </div>
        </nav>
    </aside>

    <main class="flex-1 ml-[280px] p-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Manuscript Submissions</h2>
            <div class="flex items-center gap-6">
                <div class="relative">
                    <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-full text-sm w-64 focus:ring-2 focus:ring-batstate-red/20 outline-none transition-all">
                    <svg class="w-4 h-4 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[10px] font-black uppercase text-red-600 hover:text-red-800 transition-all tracking-widest border-b-2 border-red-100">Logout</button>
                </form>
            </div>
        </div>

        <div class="flex flex-wrap gap-3 mb-8">
            <button class="px-6 py-2 rounded-full bg-batstate-red text-white text-[10px] font-black uppercase tracking-widest shadow-lg shadow-red-100">New</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-500 text-[10px] font-black uppercase tracking-widest border border-gray-100 hover:bg-gray-50 transition-all">Under Review</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-500 text-[10px] font-black uppercase tracking-widest border border-gray-100 hover:bg-gray-50 transition-all">Revisions</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-500 text-[10px] font-black uppercase tracking-widest border border-gray-100 hover:bg-gray-50 transition-all">Accepted</button>
            <button class="px-6 py-2 rounded-full bg-white text-gray-500 text-[10px] font-black uppercase tracking-widest border border-gray-100 hover:bg-gray-50 transition-all">Declined</button>
        </div>

        <div class="glass-card rounded-[2rem] shadow-xl shadow-gray-200/40 border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-batstate-red text-white">
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">ID</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">Title</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">Author</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">Stage</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest text-center">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse([1, 2, 3, 4, 5] as $index)
                    <tr class="hover:bg-red-50/30 transition-all group">
                        <td class="px-8 py-6 text-sm font-bold text-gray-400">#00{{ $index }}</td>
                        <td class="px-8 py-6">
                            <div class="text-sm font-extrabold text-gray-900 group-hover:text-batstate-red transition-colors">Sustainable Energy Solutions in Batangas City</div>
                            <div class="text-[10px] text-gray-400 mt-1 uppercase font-bold tracking-wider italic">Updated 2h ago</div>
                        </td>
                        <td class="px-8 py-6 text-sm font-bold text-gray-600">Dr. Mario Santos</td>
                        <td class="px-8 py-6">
                            <span class="text-[10px] font-black uppercase tracking-widest text-batstate-gold bg-batstate-red px-3 py-1 rounded-md">Peer Review</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <button class="bg-white border-2 border-gray-100 hover:border-batstate-red text-gray-900 px-4 py-2 rounded-xl text-[10px] font-black uppercase transition-all shadow-sm active:scale-95">
                                Manage
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-20 text-center text-gray-400 font-bold italic">No submissions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>