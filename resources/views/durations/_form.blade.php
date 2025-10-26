
    <a href="{{ route('durations.index') }}" class="text-sm font-medium inline-flex items-center mb-6 text-indigo-600 hover:text-indigo-800 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
        </svg>
       Back
    </a>
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
        <input type="text" id="title" name="title" placeholder="Enter duration title" required value="{{ isset($duration)? old('title' ,$duration->title) : '' }}"
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('title')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <label for="form" class="block text-sm font-medium text-gray-700">From</label>
        <input type="time" id="form" name="form" placeholder="Enter start time" required  value="{{ isset($duration)? date('H:i' ,strtotime($duration->form)) : '' }}"
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('form')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>
    <div>
        <label for="to" class="block text-sm font-medium text-gray-700">To</label>
        <input type="time" id="to" name="to" placeholder="Enter end time" required value="{{ isset($duration)? date('H:i' ,strtotime($duration->to)) : '' }}"
               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                @error('title')
                    <div class="mt-1 flex items-center text-red-600 text-sm">
                        
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
    </div>

    <div>
        <button type="submit"
                class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            {{ $submitbuttontext }}
        </button>
    </div>