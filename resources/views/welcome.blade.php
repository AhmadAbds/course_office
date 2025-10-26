<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

       <title>Course Office</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
       
        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
         
        @endif
    </head>
    <body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <!-- شريط التنقل -->
    <nav class="bg-white shadow-md py-4 px-6">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-2 space-x-reverse">
                <i class="fas fa-graduation-cap text-indigo-600 text-2xl"></i>
                <span class="text-xl font-bold text-gray-800">Course Office</span>
            </div>
            <div class="flex gap-4">
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition duration-300">home</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition duration-300">Contact us</a>
            </div>
        </div>
    </nav>

    <!-- المحتوى الرئيسي -->
    <main class="container mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row items-center justify-between">
            <!-- النص الترحيبي -->
            <div class="md:w-1/2 mb-10 md:mb-0 text-center md:text-right">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-6">
                    Welcome to
                    <span class="text-indigo-600">Course Office</span>
                </h1>
                <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                  An integrated platform offering the best educational courses in various fields.
Join us today and begin your educational journey with a select group of professional trainers.
                </p>
                
                <!-- الأزرار -->
                <div class="flex flex-col gap-2 sm:flex-row justify-center md:justify-start space-y-4 sm:space-y-0 sm:space-x-4 sm:space-x-reverse">
                    <a href="{{ route("login") }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-3 px-8 rounded-lg shadow-md transition duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt ml-2"></i>
                      Dashboard
                    </a>
                    <a href="{{ route("register.student") }}" class="bg-white hover:bg-gray-100 text-indigo-600 border border-indigo-600 font-medium py-3 px-8 rounded-lg shadow-md transition duration-300 flex gap-2 items-center justify-center">
                        <i class="fas fa-file-alt ml-2"></i>
                     Registaration
                    </a>
                    <a href="{{ route("courses.student") }}" class="bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-8 rounded-lg shadow-md transition duration-300 flex items-center gap-2 justify-center">
                        <i class="fas fa-play-circle ml-2"></i>
                      Watch the courses
                    </a>
                </div>
            </div>
            
            <!-- الصورة التوضيحية -->
            <div class="md:w-1/2 flex justify-center">
                <div class="relative w-full max-w-md">
                    <div class="bg-indigo-500 rounded-2xl w-80 h-80 absolute -bottom-4 -left-4 opacity-20"></div>
                    <div class="bg-white rounded-2xl shadow-xl p-6 relative z-10"><div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl h-48 flex items-center justify-center mb-6">
                            <i class="fas fa-graduation-cap text-white text-6xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2 text-center">Join thousands of learners</h3>
                        <p class="text-gray-600 text-center">Start your educational journey today with the Course Office platform.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ميزات المنصة -->
        <div class="mt-20">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Why choose Course Office?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Professional trainers</h3>
                    <p class="text-gray-600">Learn from the best trainers with extensive experience in their fields.</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-laptop-code text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Diverse content</h3>
                    <p class="text-gray-600">A wide range of courses in various fields and specializations</p>
                </div>
                
                <div class="bg-white rounded-xl shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-certificate text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Accredited certificates</h3>
                    <p class="text-gray-600">Get accredited certificates after successfully completing the courses.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- التذييل -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center space-x-2 space-x-reverse gap-2">
                        <i class="fas fa-graduation-cap text-indigo-400 text-2xl"></i>
                        <span class="text-xl font-bold">Course Office</span>
                    </div>
                    <p class="text-gray-400 mt-2">The leading e-learning platform</p>
                </div>
                
                <div class="flex gap-5">
                    <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition duration-300">
                        <i class="fab fa-linkedin-in text-xl"></i>
                    </a><a href="#" class="text-gray-400 hover:text-white transition duration-300">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-6 pt-6 text-center text-gray-400">
                <p>© 2025 All rights reserved for Course Office.</p>
            </div>
        </div>
    </footer>
</body>
</html>

