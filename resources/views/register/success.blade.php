@extends('layouts.root')
@section("title", "تم التسجيل بنجاح")
@section("content")

<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50 flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center">
        <!-- أيقونة النجاح -->
        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <!-- رسالة النجاح -->
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Registration successful</h1>
        
        @if(session('student_name'))
            <p class="text-lg text-gray-600 mb-2">Dear <span class="font-semibold text-indigo-600">{{ session('student_name') }}</span></p>
        @endif
        
        <p class="text-gray-600 mb-6">Your data has been successfully registered in our system and you will be contacted soon.</p>

        <!-- مؤشر التحميل -->
        <div class="w-full bg-gray-200 rounded-full h-2 mb-6">
            <div id="progressBar" class="bg-green-600 h-2 rounded-full transition-all duration-2000 ease-linear"></div>
        </div>

        <!-- رسالة العد التنازلي -->
        <p class="text-sm text-gray-500 mb-6">
          You will be automatically redirected to the home page within 
            <span id="countdown" class="font-bold text-green-600">3</span> 
          secounds
        </p>

        <!-- زر العودة الفوري -->
        <a href="{{ session('redirect_url', route('welcome')) }}" 
           class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition duration-300">
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
         back to home now
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let countdown = 3;
        const countdownElement = document.getElementById('countdown');
        const progressBar = document.getElementById('progressBar');
        const redirectUrl = "{{ session('redirect_url', route('welcome')) }}";
        
        // بدء تحريك شريط التقدم
        progressBar.style.width = '100%';
        
        // العد التنازلي
        const timer = setInterval(function() {
            countdown--;
            countdownElement.textContent = countdown;
            
            if (countdown <= 0) {
                clearInterval(timer);
                window.location.href = redirectUrl;
            }
        }, 1000);
        
        // إمكانية إلغاء التوجيه التلقائي بالنقر خارج الصندوق
        document.addEventListener('click', function() {
            clearInterval(timer);
            window.location.href = redirectUrl;
        });
    });
</script>

@endsection