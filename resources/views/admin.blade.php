<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - BatStateU</title>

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
                    <span class="text-2xl font-extrabold tracking-tight">IRJIEST<?php</span>
                </div>
                <div class="w-px h-8 bg-white/20"></div>
                <h1 class="text-xs font-bold tracking-[0.2em] uppercase opacity-80">Admin Console</h1>
            </div>

            <div class="flex items-center gap-6">
                <div class="relative p-2 hover:bg-white/10 rounded-lg cursor-pointer transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <div @click="open = !open" class="flex items-center gap-3 cursor-pointer group bg-white/10 p-1.5 pr-4 rounded-full hover:bg-white/20 transition-all">
                        <div class="w-9 h-9 bg-white rounded-full border-2 border-white/30 overflow-hidden">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=fff&color=800000" alt="Profile">
                        </div>
                        <span class="text-sm font-bold uppercase tracking-wide">Admin</span>
                        <svg class="w-4 h-4" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-width="3" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    <div x-show="open" @click.away="open = false" class="absolute top-full right-0 mt-3 w-48 bg-white rounded-xl shadow-2xl py-2 text-gray-700 border border-gray-100">
                        <form action="{{ Route::has('logout') ? route('logout') : '#' }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-bold hover:bg-red-50 text-red-600 transition-colors">Logout</button>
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
                            Dashboard
                        </a>
                        <a href="submissions" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Submissions
                        </a>
                    </div>
                </div>

                <div class="mb-8">
                    <div class="flex items-center gap-3 px-4 mb-4">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Management</span>
                        <div class="w-full h-px bg-gray-100"></div>
                    </div>
                    <div class="space-y-1">
                        <a href="user_roles" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Users & Roles
                        </a>
                        <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Review Tools
                        </a>
                    </div>
                </div>

                <div class="mb-8">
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

        <main class="flex-1 ml-[280px] p-10">
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Overview</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                @php 
                    $stats_items = [
                        ['label' => 'Submissions', 'val' => 120, 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['label' => 'Under Review', 'val' => 120, 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['label' => 'Published', 'val' => 120, 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['label' => 'Total Users', 'val' => 120, 'icon' => 'M12 4.354a4 4 0 110 5.292']
                    ]; 
                @endphp

                @foreach($stats_items as $item)
                <div class="group relative bg-gradient-to-br from-red-800 to-red-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 text-white/10 group-hover:text-white/20 transition-all">
                        <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <div class="text-[10px] font-black uppercase tracking-widest text-red-100/80 mb-2">{{ $item['label'] }}</div>
                        <div class="text-5xl font-black tracking-tighter">{{ $item['val'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mb-10">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-extrabold text-gray-900">Recent Submissions</h3>
                    <a href="#" class="text-sm font-bold text-batstate-red hover:underline">View All</a>
                </div>
                
                <div class="bg-white rounded-[2rem] border border-gray-200 overflow-hidden shadow-sm">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-100">
                                <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Title</th>
                                <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Primary Author</th>
                                <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach([1,2,3] as $item)
                            <tr class="hover:bg-red-50/20 transition-colors group">
                                <td class="px-8 py-6 font-bold text-gray-900 text-base">Innovative Agricultural Practices in Batangas Province</td>
                                <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Dr. Mario Santos</span></td>
                                <td class="px-8 py-6">
                                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-orange-100 text-orange-700 border border-orange-200">
                                        Under Review
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <button class="bg-white border-2 border-gray-100 hover:border-batstate-red text-gray-900 hover:text-batstate-red px-5 py-2 rounded-xl text-xs font-black uppercase transition-all shadow-sm active:scale-95">
                                        View Details
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 border-t border-gray-100 pt-8">
                <div class="flex items-center gap-3 mb-8">
                    <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">Quick Actions</h3>
                    <div class="h-px bg-gray-100 flex-1"></div>
                </div>
                
                <div class="flex flex-wrap gap-6">
                    <button class="flex items-center gap-4 bg-gray-900 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-batstate-red transition-all shadow-xl hover:shadow-red-100 group active:scale-95">
                        <svg class="w-4 h-4 text-batstate-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                        Add Users
                    </button>
                    <button class="flex items-center gap-4 bg-gray-900 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-batstate-red transition-all shadow-xl hover:shadow-red-100 group active:scale-95">
                        <svg class="w-4 h-4 text-batstate-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Create Issue
                    </button>
                    <button class="flex items-center gap-4 bg-gray-900 text-white px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-widest hover:bg-batstate-red transition-all shadow-xl hover:shadow-red-100 group active:scale-95">
                        <svg class="w-4 h-4 text-batstate-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Journal Settings
                    </button>
                </div>
            </div>
        </main>
    </div>
</body>
</html>