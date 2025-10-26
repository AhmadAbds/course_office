<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Course;
use App\Models\Register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
     $registers = Register::all();
    
    // لكل مسجل، جلب جميع دوراته ومدنه
    foreach ($registers as $register) {
        $register->courses = DB::table('course_register')
            ->join('courses', 'course_register.course_id', '=', 'courses.id')
            ->join('cities', 'course_register.city_id', '=', 'cities.id')
            ->where('course_register.register_id', $register->id)
            ->select('courses.title as course_name', 'cities.name as city_name')
            ->get();
    }
    
    return view("register.index", compact("registers"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::with('cities')->get();
    return view("register.create", compact("courses"));
    }

    /**
     * Store a newly created resource in storage.
     */
  
   public function store(Request $request)
{
    try {
        // عرض البيانات الكاملة للتdebug
    
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'courses' => 'required|array|min:1', 
        ]);

        // تحقق من وجود cities في الطلب
        if (!$request->has('cities')) {
            return back()->withErrors('يجب اختيار مدينة لكل دورة')->withInput();
        }

        // تحقق من أن كل دورة لها مدينة
        $errors = [];
        foreach ($request->courses as $courseId) {
            if (!isset($request->cities[$courseId])) {
                $course = Course::find($courseId);
                $errors[] = "يجب اختيار مدينة للدورة: " . ($course->title ?? $courseId);
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // استخدام transaction
        return DB::transaction(function () use ($request) {
            // إنشاء التسجيل
            $register = Register::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);

            // إضافة البيانات لجدول الـ pivot
            foreach ($request->courses as $courseId) {
                $cityId = $request->cities[$courseId];
                
                DB::table('course_register')->insert([
                    'register_id' => $register->id,
                    'course_id' => $courseId,
                    'city_id' => $cityId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect()->route("register.index")->with('success', 'تم التسجيل بنجاح');
        });

    } catch (\Exception $e) {
        return back()->withErrors('حدث خطأ: ' . $e->getMessage())->withInput();
    }
}
// student register
 public function createbystudent()
    {
        $courses = Course::with('cities')->get();
    return view("register.student", compact("courses"));
    }

    public function storestudent(Request $request)
{
    try {
        // عرض البيانات الكاملة للتdebug
    
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'courses' => 'required|array|min:1', 
        ]);

        // تحقق من وجود cities في الطلب
        if (!$request->has('cities')) {
            return back()->withErrors('يجب اختيار مدينة لكل دورة')->withInput();
        }

        // تحقق من أن كل دورة لها مدينة
        $errors = [];
        foreach ($request->courses as $courseId) {
            if (!isset($request->cities[$courseId])) {
                $course = Course::find($courseId);
                $errors[] = "يجب اختيار مدينة للدورة: " . ($course->title ?? $courseId);
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // استخدام transaction
        return DB::transaction(function () use ($request) {
            // إنشاء التسجيل
            $register = Register::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);

            // إضافة البيانات لجدول الـ pivot
            foreach ($request->courses as $courseId) {
                $cityId = $request->cities[$courseId];
                
                DB::table('course_register')->insert([
                    'register_id' => $register->id,
                    'course_id' => $courseId,
                    'city_id' => $cityId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

           // إرجاع إلى صفحة النجاح مع البيانات
            return redirect()->route('register.success')->with([
                'success' => 'Registration successful',
                'student_name' => $request->first_name . ' ' . $request->last_name,
                'redirect_url' => route('welcome')
            ]);

        });

    } catch (\Exception $e) {
        return back()->withErrors('حدث خطأ: ' . $e->getMessage())->withInput();
    }
}
    /**
     * Display the specified resource.
     */
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // جلب البيانات الحالية للمسجل
    $register = Register::findOrFail($id);
    
    // جلب جميع الدورات مع مدنها
    $courses = Course::with('cities')->get();
    
    // جلب الدورات الحالية للمسجل
    $currentCourses = DB::table('course_register')
        ->where('register_id', $id)
        ->pluck('city_id', 'course_id')
        ->toArray();
    
    return view('register.edit', compact('register', 'courses', 'currentCourses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         try {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'courses' => 'required|array|min:1',
        ]);

        // تحقق من المدن
        if (!$request->has('cities')) {
            return back()->withErrors('يجب اختيار مدينة لكل دورة')->withInput();
        }

        $errors = [];
        foreach ($request->courses as $courseId) {
            if (!isset($request->cities[$courseId])) {
                $course = Course::find($courseId);
                $errors[] = "يجب اختيار مدينة للدورة: " . ($course->title ?? $courseId);
            }
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // استخدام transaction للتحديث
        return DB::transaction(function () use ($request, $id) {
            // تحديث بيانات المسجل
            Register::where('id', $id)->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);

            // حذف البيانات القديمة من الـ pivot
            DB::table('course_register')->where('register_id', $id)->delete();

            // إضافة البيانات الجديدة لجدول الـ pivot
            foreach ($request->courses as $courseId) {
                $cityId = $request->cities[$courseId];
                
                DB::table('course_register')->insert([
                    'register_id' => $id,
                    'course_id' => $courseId,
                    'city_id' => $cityId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return redirect()->route("register.index")->with('success', 'تم التحديث بنجاح');
        });

    } catch (\Exception $e) {
        return back()->withErrors('حدث خطأ: ' . $e->getMessage())->withInput();
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::table('course_register')->where('register_id', $id)->delete();
    
    // ثم حذف التسجيل
    Register::where('id', $id)->delete();
    
    return redirect()->route('register.index')->with('success', 'تم الحذف بنجاح');
    }
}
