 <a href="{{ route('courses.index') }}" class="text-sm font-medium inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
       Back
    </a>
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
        <input type="text" id="title" name="title" placeholder="Enter category title" required value="{{ isset($course)? old('title' ,$course->title) : '' }}"
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('title')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Featured Image</label>
        <div class="mt-1 flex flex-col gap-4">
            <input type="file" id="image" name="image" 
                   class="block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-md file:border-0
                          file:text-sm file:font-semibold
                          file:bg-indigo-50 file:text-indigo-700
                          hover:file:bg-indigo-100">
                          @isset($course)
                                 <img src="{{ asset('storage/course_images/' . basename($course->image)) }}" width="120px" class="rounded-xl" alt="{{ $course->title }}">
                          @endisset 
                           
                          
        </div>
        @error('image')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="4" required 
                  class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                  placeholder="Write your category content here...">{{ isset($course)? old('description' ,$course->description) : '' }}</textarea>
                   @error('description')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

 <div>
                <label  class="block text-sm font-medium text-gray-700 mb-1">Cities</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($cities as $city)
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="cities[]" 
                         value="{{ $city->id }}"
{{ in_array($city->id, is_array(old('cities')) ? old('cities') : (isset($course) ? $course->cities->pluck('id')->toArray() : [])) ? 'checked' : '' }}
     class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2">{{ $city->name }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
        <select name="category_id" id="category_id" class="mt-1 block w-[400px] px-3 py-2 border border-gray-300 rounded-md shadow-sm" >
            @foreach ($categories as $category )
                <option value="{{ $category->id }}" @isset($course)
                        {{ (old('category_id', isset($course) ? $course->category_id : '') == $category->id) ? 'selected' : '' }}@endisset>
                    
                    
                    {{ $category->title }}
                </option>
            @endforeach
        </select>
    </div>

     <div>
        <label for="teacher_id" class="block text-sm font-medium text-gray-700">teacher</label>
        <select name="teacher_id" id="teacher_id" class="mt-1 block w-[400px] px-3 py-2 border border-gray-300 rounded-md shadow-sm" required >
            @foreach ($teachers as $teacher )
                <option value="{{ $teacher->id }}" @isset($course)
                        {{ (old('teacher_id', isset($course) ? $course->teacher_id : '') == $teacher->id) ? 'selected' : '' }} @endisset>
                    {{ $teacher->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="duration_id" class="block text-sm font-medium text-gray-700">duration</label>
        <select name="duration_id" id="duration_id" class="mt-1 block w-[400px] px-3 py-2 border border-gray-300 rounded-md shadow-sm" required >
            @foreach ($durations as $duration )
                <option value="{{ $duration->id }}" @isset($course)
                         {{ (old('duration_id', isset($course) ? $course->duration_id : '') == $duration->id) ? 'selected' : '' }} @endisset>

                    
                {{ $duration->title }} : From {{ date('H:i',strtotime($duration->form ))}} To {{ date('H:i',strtotime($duration->to))}}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="price" class="block text-sm font-medium text-gray-700">price</label>
        <input type="number" id="price" name="price" placeholder="Enter price for course" required  value="{{ isset($course)? old('price' ,$course->price) : '' }}"
               class="mt-1 block w-[400px] px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('price')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        <i class="fas fa-exclamation-circle ml-1"></i>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <label for="currency" class="block text-sm font-medium text-gray-700">Currency</label>
        <select name="currency" id="currency" class="mt-1 block w-[400px] px-3 py-2 border border-gray-300 rounded-md shadow-sm" required >
            <option value="SYR" {{ old('currency' , $course->currency ?? '') == 'SYR' ? 'selected' : '' }}>SYR</option>
            <option value="USD" {{ old('currency' , $course->currency ?? '') == 'USD' ? 'selected' : '' }}>USD</option>
            <option value="EUR" {{ old('currency' , $course->currency ?? '') == 'ERU' ? 'selected' : ''  }}>ERP</option>
            <option value="GBP" {{ old('currency' , $course->currency ?? '') == 'GBP' ? 'selected' : ''  }} >GBP</option>
        </select>
    </div>

    <div>
        <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Add Course
        </button>
    </div>