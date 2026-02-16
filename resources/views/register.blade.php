<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | IRJIEST Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Professional University Background with Overlay */
        body {
            background: linear-gradient(rgba(255, 255, 255, 0.93), rgba(255, 255, 255, 0.93)), 
                        url('https://www.batstate-u.edu.ph/wp-content/uploads/2021/06/ALANGILAN-scaled.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
        }
    </style>
</head>
<body class="font-sans min-h-screen flex flex-col">

    <nav class="bg-[#800000] h-20 flex items-center shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 w-full flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <img src="https://www.nutritionmasterclass.com.ph/sites/default/files/2023-03/Batangas%20State%20University.jpg" alt="BSU" class="h-14 w-14 bg-white rounded-full p-1 border border-gray-200">
                <span class="text-2xl font-bold text-white tracking-wide uppercase">IRJIEST</span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="/" class="text-white/90 hover:text-white transition text-xs font-bold tracking-widest">HOME</a>
                <a href="/login" class="bg-white text-[#800000] px-6 py-2 rounded shadow-md font-bold text-xs hover:bg-gray-100 transition uppercase">Login</a>
            </div>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center py-12 px-6">
        <div class="bg-white w-full max-w-3xl shadow-2xl rounded-sm border-t-[6px] border-[#800000]">
            
            <div class="p-8 md:p-12">
                <div class="mb-10 border-b border-gray-100 pb-6">
                    <h2 class="text-3xl font-bold text-gray-800 tracking-tight">Create Account</h2>
                    <p class="text-gray-500 mt-2 italic text-sm">International Research Journal of Innovations in Engineering, Science and Technology</p>
                </div>

                <!-- SUCCESS MESSAGE -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-600 rounded-md">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-bold text-green-800 text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ERROR MESSAGES -->
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-600 rounded-md">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3 mt-0.5"></i>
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

                @if (session('error'))
                    <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-600 rounded-md">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 text-xl mr-3"></i>
                            <div>
                                <p class="font-bold text-red-800 text-sm">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="/register" method="POST" class="space-y-8">
                    @csrf

                    <div class="space-y-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-[0.2em]">Select Portal Role</label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            @foreach(['author' => 'Author', 'reviewer' => 'Reviewer', 'editor' => 'Editor'] as $val => $label)
                            <label class="flex items-center p-4 border border-gray-200 rounded-md cursor-pointer hover:bg-gray-50 hover:border-[#800000] transition group">
                                <input type="radio" name="role" value="{{ $val }}" class="w-4 h-4 text-[#800000] focus:ring-[#800000]" required {{ old('role') == $val ? 'checked' : '' }}>
                                <span class="ml-3 font-bold text-gray-700 group-hover:text-[#800000] uppercase text-sm tracking-wide">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-[0.2em] border-l-4 border-[#800000] pl-2">Personal Details</label>
                        <div class="grid md:grid-cols-2 gap-6">
                            <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="Given Name" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] focus:ring-1 focus:ring-[#800000] outline-none transition placeholder:text-gray-300">
                            <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Surname" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] focus:ring-1 focus:ring-[#800000] outline-none transition placeholder:text-gray-300">
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Official Institutional Email" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] focus:ring-1 focus:ring-[#800000] outline-none transition placeholder:text-gray-300">
                        <input type="text" name="affiliation" value="{{ old('affiliation') }}" placeholder="Full Affiliation / Institution" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] focus:ring-1 focus:ring-[#800000] outline-none transition placeholder:text-gray-300">
                    </div>

                    <div class="space-y-4">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-[0.2em] border-l-4 border-[#800000] pl-2">Account Location & Security</label>
                        <div class="grid md:grid-cols-2 gap-6">
                            
                            <select name="country" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] outline-none transition bg-white text-gray-700">
                                <option value="" disabled {{ old('country') ? '' : 'selected' }}>Select Your Country</option>
                                @php
                                    $countries = ["Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, North", "Korea, South", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Macedonia", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Samoa", "San Marino", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "Timor-Leste", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"];
                                @endphp
                                @foreach($countries as $country)
                                    <option value="{{ $country }}" {{ old('country') == $country ? 'selected' : '' }}>
                                        {{ $country }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Contact Number (Optional)" class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] outline-none transition">
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <input type="password" name="password" placeholder="Password" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] outline-none transition">
                            <input type="password" name="password_confirmation" placeholder="Confirm Password" required class="w-full px-4 py-3 border border-gray-300 rounded-md focus:border-[#800000] outline-none transition">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#800000] text-white py-4 rounded-md font-bold text-lg hover:bg-[#600000] shadow-xl transition duration-300 tracking-widest uppercase">
                        Confirm Registration
                    </button>
                </form>

                <div class="mt-12 pt-8 border-t border-gray-100 text-center">
                    <p class="text-gray-600 text-sm font-medium">Already registered with IRJIEST? <a href="/login" class="text-[#800000] font-bold hover:underline ml-1">LOG IN HERE</a></p>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-6 text-center text-gray-500 text-[10px] tracking-[0.3em] uppercase">
        &copy; 2026 IRJIEST | Batangas State University - The National Engineering University
    </footer>

</body>
</html>