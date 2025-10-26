<aside class="bg-gray-800 text-white w-full md:w-64 md:min-h-screen p-4">
    <!-- عنوان السايدبار -->
   <div class="mb-8">
       <a href="{{ route("welcome") }}"> <h2 class="text-2xl font-bold text-center text-blue-400">Course-Office</h2></a>
    </div>
    
    <!-- قائمة التنقل -->
    <nav class="sticky top-2">
        <ul class="space-y-2">
            <li class="w-full flex justify-center items-center flex-col gap-3 p-4 bg-gray-700 rounded-xl shadow-lg border border-gray-600">
                <img src="{{ asset('images/users/' .auth()->user()->avatar)}}" class="w-24 h-24 rounded-full object-cover border-4 border-blue-500 shadow-md" alt="img">
                <p class="text-md font-semibold text-gray-100">{{ auth()->user()->name }}</p>
            </li>

          <li>
                <a href="{{ route('courses.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-blue-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    Courses
                </a>
            </li>
            <li>
                <a href="{{ route('categories.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-green-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Categories
                </a>
            </li>
            
            <li>
                <a href="{{ route('teachers.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-purple-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Teachers
                </a>
            </li>
            
            <li>
                <a href="{{ route('durations.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-orange-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Durations
                </a>
            </li>
            
            <li>
                <a href="{{ route('cities.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-gray-500 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Cities
                </a>
            </li>

          <li>
    <a href="{{ route('register.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-yellow-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        <span>Register</span>
    </a>
</li>
       <li>
    <a href="{{ route('services.index') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-slate-700 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span>Services</span>
    </a>
</li>

           <li>
    <a href="{{ route('profile') }}" class="flex items-center p-3 rounded-lg transition-all duration-300 hover:bg-indigo-600 hover:shadow-md hover:translate-x-2 hover:text-white text-gray-200">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14a3 3 0 100-6 3 3 0 000 6z"></path>
        </svg>
        Update Profile
    </a>
</li>
            
            <!-- تسجيل الخروج -->
            <li class="pt-4 mt-4 border-t border-gray-600">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full p-3 rounded-lg transition-all duration-300 hover:bg-red-700 hover:shadow-md hover:translate-x-2 text-gray-200 hover:text-white bg-red-600">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside> 
