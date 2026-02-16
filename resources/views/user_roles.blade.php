<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users & Roles - BatStateU</title>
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
            <span class="text-xl font-extrabold text-batstate-red tracking-tight">IRJIEST</span>
        </div>

        <nav class="space-y-6">
            <div class="space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('submissions.index') }}" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Submissions
                </a>
            </div>

            <div>
                <div class="flex items-center gap-3 px-4 mb-4">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Management</span>
                    <div class="w-full h-px bg-gray-100"></div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('user_roles.index') }}" class="flex items-center gap-4 px-4 py-3 text-batstate-red bg-red-50 rounded-2xl font-bold border-r-4 border-batstate-red">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                        Users & Roles
                    </a>
                    <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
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
            <h2 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Users & Roles</h2>
            <div class="flex items-center gap-4">
                <button class="bg-batstate-red text-white px-6 py-2.5 rounded-full font-bold text-sm shadow-lg shadow-red-100 hover:scale-105 active:scale-95 transition-all flex items-center gap-2">
                    <span>+</span> Add User
                </button>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-black uppercase text-gray-400 hover:text-batstate-red transition-all tracking-widest">Logout</button>
                </form>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 mb-8">
            <div class="relative">
                <input type="text" placeholder="Search name, email..." class="pl-10 pr-4 py-2.5 bg-white border border-gray-200 rounded-full text-sm w-80 focus:ring-2 focus:ring-batstate-red/20 outline-none transition-all">
                <svg class="w-4 h-4 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <select class="px-4 py-2.5 bg-white border border-gray-200 rounded-full text-sm font-bold text-gray-600 focus:ring-2 focus:ring-batstate-red/20 outline-none">
                <option>Role</option>
                <option>Admin</option>
                <option>Editor</option>
            </select>
            <select class="px-4 py-2.5 bg-white border border-gray-200 rounded-full text-sm font-bold text-gray-600 focus:ring-2 focus:ring-batstate-red/20 outline-none">
                <option>Status</option>
                <option>Active</option>
                <option>Inactive</option>
            </select>
        </div>

        <div class="glass-card rounded-[2rem] shadow-xl shadow-gray-200/40 border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-batstate-red text-white">
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">Name</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest">Username</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest text-center">Roles</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-widest text-right">Registered</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-red-50/30 transition-all group">
                        <td class="px-8 py-6 text-sm font-extrabold text-gray-900">Ana Reyes</td>
                        <td class="px-8 py-6 text-sm text-gray-500 font-bold italic">ana01</td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-[10px] font-black uppercase tracking-tighter">Admin, Editor</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full inline-block ring-4 ring-green-50"></span>
                        </td>
                        <td class="px-8 py-6 text-xs text-gray-400 font-bold text-right">Feb 01, 2026</td>
                    </tr>
                    <tr class="hover:bg-red-50/30 transition-all group">
                        <td class="px-8 py-6 text-sm font-extrabold text-gray-900">Mark Santos</td>
                        <td class="px-8 py-6 text-sm text-gray-500 font-bold italic">san02</td>
                        <td class="px-8 py-6 text-center">
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-[10px] font-black uppercase tracking-tighter">Editor</span>
                        </td>
                        <td class="px-8 py-6 text-center">
                            <span class="w-2.5 h-2.5 bg-green-500 rounded-full inline-block ring-4 ring-green-50"></span>
                        </td>
                        <td class="px-8 py-6 text-xs text-gray-400 font-bold text-right">Feb 05, 2026</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>