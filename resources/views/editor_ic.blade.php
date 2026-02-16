<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Editor-in-Chief Dashboard | IRJIEST</title>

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

    <!-- Simple Assignment Modal -->
    <div x-data="{ 
        showModal: false,
        selectedCategory: '',
        editors: {
            'Science': [
                { name: 'Dr. Maria Cruz', active: 8 },
                { name: 'Dr. Elena Santos', active: 5 }
            ],
            'Engineering': [
                { name: 'Dr. Roberto Garcia', active: 6 },
                { name: 'Dr. Antonio Reyes', active: 9 }
            ],
            'Technology': [
                { name: 'Dr. Lisa Mendoza', active: 4 },
                { name: 'Dr. Carlos Torres', active: 7 }
            ],
            'Mathematics': [
                { name: 'Dr. Juan Santos', active: 3 },
                { name: 'Dr. Patricia Gomez', active: 5 }
            ],
            'Social Sciences': [
                { name: 'Dr. Ana Garcia', active: 5 },
                { name: 'Dr. Miguel Reyes', active: 6 }
            ],
            'Education': [
                { name: 'Dr. Pedro Ramos', active: 4 },
                { name: 'Dr. Sofia Cruz', active: 7 }
            ]
        }
    }" x-cloak>
        <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" x-transition>
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm" @click="showModal = false"></div>
                
                <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-extrabold text-gray-900">Assign to Editor</h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-900">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Select Category</label>
                        <select x-model="selectedCategory" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl font-bold focus:border-batstate-red focus:outline-none">
                            <option value="">-- Choose Category --</option>
                            <option value="Science">Science</option>
                            <option value="Engineering">Engineering</option>
                            <option value="Technology">Technology</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="Social Sciences">Social Sciences</option>
                            <option value="Education">Education</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Select Editor</label>
                        <select class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl font-bold focus:border-batstate-red focus:outline-none" :disabled="!selectedCategory">
                            <option value="">-- Choose Editor --</option>
                            <template x-if="selectedCategory && editors[selectedCategory]">
                                <template x-for="editor in editors[selectedCategory]" :key="editor.name">
                                    <option :value="editor.name" x-text="`${editor.name} (${editor.active} active)`"></option>
                                </template>
                            </template>
                        </select>
                        <p x-show="!selectedCategory" class="mt-2 text-xs text-gray-500 font-medium">Please select a category first</p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Review Due Date</label>
                        <input type="date" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl font-bold focus:border-batstate-red focus:outline-none">
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Notes/Instructions (Optional)</label>
                        <textarea rows="3" placeholder="Add any special instructions for the editor..." class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl font-medium focus:border-batstate-red focus:outline-none resize-none"></textarea>
                    </div>

                    <div class="flex gap-3">
                        <button @click="showModal = false" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-900 px-6 py-3 rounded-xl font-bold transition-all">
                            Cancel
                        </button>
                        <button class="flex-1 bg-batstate-red hover:bg-red-900 text-white px-6 py-3 rounded-xl font-bold transition-all shadow-lg">
                            Assign
                        </button>
                    </div>
                </div>
            </div>
        </div>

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
                    <h1 class="text-xs font-bold tracking-[0.2em] uppercase opacity-80">Editor-in-Chief</h1>
                </div>

                <div class="flex items-center gap-6">
                    <div class="relative p-2 hover:bg-white/10 rounded-lg cursor-pointer transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>

                    <div class="relative" x-data="{ open: false }">
                        <div @click="open = !open" class="flex items-center gap-3 cursor-pointer group bg-white/10 p-1.5 pr-4 rounded-full hover:bg-white/20 transition-all">
                            <div class="w-9 h-9 bg-white rounded-full border-2 border-white/30 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name=Chief&background=fff&color=800000" alt="Profile">
                            </div>
                            <span class="text-sm font-bold uppercase tracking-wide">Dr. Jose Santos</span>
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
                                Dashboard
                            </a>
                            <a href="#" class="flex items-center gap-4 px-4 py-3 text-gray-500 hover:text-batstate-red font-bold transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Editors
                            </a>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-center gap-3 px-4 mb-4">
                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest whitespace-nowrap">Submissions</span>
                            <div class="w-full h-px bg-gray-100"></div>
                        </div>
                        <div class="space-y-1">
                            <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                New
                                <span class="ml-auto bg-batstate-red text-white text-[10px] font-black px-2 py-0.5 rounded-full">15</span>
                            </a>
                            <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Assigned
                            </a>
                            <a href="#" class="flex items-center gap-4 px-4 py-2 text-gray-600 hover:text-batstate-red font-bold transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Completed
                            </a>
                        </div>
                    </div>
                </nav>
            </aside>

            <main class="flex-1 ml-[280px] p-10">
                <div class="mb-8">
                    <h2 class="text-3xl font-extrabold text-gray-900">Dashboard</h2>
                    <p class="text-gray-500 mt-1 font-medium">Manage submissions and assign to editors</p>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="group relative bg-gradient-to-br from-red-800 to-red-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase tracking-widest text-red-100/80 mb-2">New Submissions</div>
                            <div class="text-5xl font-black tracking-tighter">15</div>
                        </div>
                    </div>

                    <div class="group relative bg-gradient-to-br from-orange-800 to-orange-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase tracking-widest text-orange-100/80 mb-2">Assigned</div>
                            <div class="text-5xl font-black tracking-tighter">42</div>
                        </div>
                    </div>

                    <div class="group relative bg-gradient-to-br from-blue-800 to-blue-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase tracking-widest text-blue-100/80 mb-2">Active Editors</div>
                            <div class="text-5xl font-black tracking-tighter">18</div>
                        </div>
                    </div>

                    <div class="group relative bg-gradient-to-br from-emerald-800 to-emerald-950 rounded-[2rem] p-8 text-white shadow-lg overflow-hidden">
                        <div class="relative z-10">
                            <div class="text-[10px] font-black uppercase tracking-widest text-emerald-100/80 mb-2">Completed</div>
                            <div class="text-5xl font-black tracking-tighter">87</div>
                        </div>
                    </div>
                </div>

                <!-- New Submissions -->
                <div class="mb-10">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-extrabold text-gray-900">New Submissions</h3>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] border border-gray-200 overflow-hidden shadow-sm">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">ID</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Title</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Author</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Date</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-black text-gray-500 text-sm">MS-234</span></td>
                                    <td class="px-8 py-6 font-bold text-gray-900 max-w-md">Climate Change Impact on Coastal Biodiversity in Batangas Bay</td>
                                    <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Dr. Elena Reyes</span></td>
                                    <td class="px-8 py-6"><span class="text-sm font-semibold text-gray-600">Feb 14, 2026</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <button @click="showModal = true" class="bg-batstate-red text-white px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-red-900 transition-all shadow-sm">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-black text-gray-500 text-sm">MS-235</span></td>
                                    <td class="px-8 py-6 font-bold text-gray-900 max-w-md">Structural Analysis of Bamboo-Reinforced Concrete</td>
                                    <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Engr. Roberto Cruz</span></td>
                                    <td class="px-8 py-6"><span class="text-sm font-semibold text-gray-600">Feb 14, 2026</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <button @click="showModal = true" class="bg-batstate-red text-white px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-red-900 transition-all shadow-sm">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-black text-gray-500 text-sm">MS-236</span></td>
                                    <td class="px-8 py-6 font-bold text-gray-900 max-w-md">AI-Powered Disease Detection in Banana Plantations</td>
                                    <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Dr. Maria Gonzales</span></td>
                                    <td class="px-8 py-6"><span class="text-sm font-semibold text-gray-600">Feb 13, 2026</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <button @click="showModal = true" class="bg-batstate-red text-white px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-red-900 transition-all shadow-sm">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-black text-gray-500 text-sm">MS-237</span></td>
                                    <td class="px-8 py-6 font-bold text-gray-900 max-w-md">Sustainable Agricultural Practices for Rice Production</td>
                                    <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Dr. Ramon Santos</span></td>
                                    <td class="px-8 py-6"><span class="text-sm font-semibold text-gray-600">Feb 12, 2026</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <button @click="showModal = true" class="bg-batstate-red text-white px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-red-900 transition-all shadow-sm">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-black text-gray-500 text-sm">MS-238</span></td>
                                    <td class="px-8 py-6 font-bold text-gray-900 max-w-md">Renewable Energy Solutions for Rural Communities</td>
                                    <td class="px-8 py-6"><span class="font-bold text-gray-600 italic">Dr. Carlos Villanueva</span></td>
                                    <td class="px-8 py-6"><span class="text-sm font-semibold text-gray-600">Feb 11, 2026</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <button @click="showModal = true" class="bg-batstate-red text-white px-5 py-2 rounded-xl text-xs font-black uppercase hover:bg-red-900 transition-all shadow-sm">
                                            Assign
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Editors Overview -->
                <div class="mb-10">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-extrabold text-gray-900">Editors Overview</h3>
                    </div>
                    
                    <div class="bg-white rounded-[2rem] border border-gray-200 overflow-hidden shadow-sm">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-100">
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Editor</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Category</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Active</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest">Completed</th>
                                    <th class="px-8 py-5 text-[11px] font-black text-gray-700 uppercase tracking-widest text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-bold text-gray-900">Dr. Maria Cruz</span></td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-blue-100 text-blue-700 border border-blue-200">
                                            Science
                                        </span>
                                    </td>
                                    <td class="px-8 py-6"><span class="text-2xl font-black text-gray-900">8</span></td>
                                    <td class="px-8 py-6"><span class="text-lg font-bold text-gray-600">23</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-orange-100 text-orange-700 border border-orange-200">
                                            High Load
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-bold text-gray-900">Dr. Elena Santos</span></td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-blue-100 text-blue-700 border border-blue-200">
                                            Science
                                        </span>
                                    </td>
                                    <td class="px-8 py-6"><span class="text-2xl font-black text-gray-900">5</span></td>
                                    <td class="px-8 py-6"><span class="text-lg font-bold text-gray-600">18</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-green-100 text-green-700 border border-green-200">
                                            Available
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-bold text-gray-900">Dr. Roberto Garcia</span></td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-purple-100 text-purple-700 border border-purple-200">
                                            Engineering
                                        </span>
                                    </td>
                                    <td class="px-8 py-6"><span class="text-2xl font-black text-gray-900">6</span></td>
                                    <td class="px-8 py-6"><span class="text-lg font-bold text-gray-600">31</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-yellow-100 text-yellow-700 border border-yellow-200">
                                            Moderate
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-red-50/20 transition-colors">
                                    <td class="px-8 py-6"><span class="font-bold text-gray-900">Dr. Lisa Mendoza</span></td>
                                    <td class="px-8 py-6">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-green-100 text-green-700 border border-green-200">
                                            Technology
                                        </span>
                                    </td>
                                    <td class="px-8 py-6"><span class="text-2xl font-black text-gray-900">4</span></td>
                                    <td class="px-8 py-6"><span class="text-lg font-bold text-gray-600">15</span></td>
                                    <td class="px-8 py-6 text-right">
                                        <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-green-100 text-green-700 border border-green-200">
                                            Available
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>