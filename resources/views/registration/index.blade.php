@extends('layouts.app')

@section('title', 'রেজিস্ট্রেশন')

@section('content')
    <!-- Success Message -->
    @if (session('success'))
        <div class="bg-green-50 border-2 border-green-200 rounded-xl p-6 mb-6 shadow-lg animate-slideDown">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3 flex-1">
                    <h3 class="text-lg font-semibold text-green-800">{{ session('success') }}</h3>
                    <p class="mt-2 text-green-700">
                        আপনার রেজিস্ট্রেশন আইডি: <span class="font-bold text-xl">{{ session('registration_id') }}</span>
                    </p>

                    @if (session('registration_id') && session('parents_phone'))
                        <div class="mt-4">
                            <a class="inline-block bg-gradient-to-r from-green-500 to-teal-500 text-white px-6 py-3 rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all font-semibold"
                                href="{{ route('admit-card.view', ['registrationId' => session('registration_id'), 'phone' => session('parents_phone')]) }}"
                                target="_blank" class="btn btn-primary">
                                প্রবেশপত্র দেখুন
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-6 shadow-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-red-800 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-6 shadow-lg">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <ul class="list-disc list-inside text-red-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if (config('app.registration_open'))
    <!-- Registration Form Card -->
    <div id="register" class="bg-white rounded-2xl shadow-2xl overflow-hidden mb-8">
        <div class="h-2 bg-brand-green"></div>
        <div class="px-4 md:px-8 pt-5 pb-4 border-b-2 border-gray-100">
            <!-- Mobile: logos in a row above the title -->
            <div class="flex md:hidden justify-between items-center mb-3">
                <img src="assets/story-logo.jpg" class="w-16 h-auto" alt="Story Logo">
                <img src="assets/bpsc-logo.png" class="w-14 h-auto" alt="BPSC Logo">
            </div>
            <div class="flex items-center gap-6">
                <img src="assets/story-logo.jpg" class="hidden md:block w-24 h-auto flex-shrink-0" alt="Story Logo">
                {{-- Font sizes scale with this box's width so the school name always fits on one line --}}
                <div class="flex-1 min-w-0 text-center" style="container-type: inline-size;">
                    <h1 class="font-bold text-gray-900 leading-snug whitespace-nowrap"
                        style="font-size: 5.5vw; font-size: min(calc(100cqw / 13), 2.75rem);">
                        বসুন্ধরা পাবলিক স্কুল এন্ড কলেজ
                    </h1>
                    <div class="inline-block mt-2 bg-brand-red text-white font-bold px-4 md:px-6 py-1.5 md:py-2 rounded-lg shadow-md leading-snug"
                        style="font-size: 4vw; font-size: min(calc(100cqw / 17.5), 1.75rem);">
                        মুক্তিযুদ্ধের গল্প প্রতিযোগিতা-২০২৬
                    </div>
                </div>
                <img src="assets/bpsc-logo.png" class="hidden md:block w-20 h-auto flex-shrink-0" alt="BPSC Logo">
            </div>
        </div>
        <div class="p-6 md:p-8">

        <div class="text-center mb-4">
            <h2 class="inline-block bg-brand-green text-white text-xl font-bold px-6 py-1.5 rounded-md shadow">প্রতিযোগীর তথ্য</h2>
        </div>


        <form method="POST" action="{{ route('registration.store') }}" class="space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-gray-700 font-semibold mb-2">
                    শিক্ষার্থীর পূর্ণ নাম <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors @error('name') border-red-500 @enderror"
                    placeholder="শিক্ষার্থীর পূর্ণ নাম লিখুন" required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- School -->
            <div>
                <label for="school" class="block text-gray-700 font-semibold mb-2">
                    স্কুল / প্রতিষ্ঠানের নাম <span class="text-red-500">*</span>
                </label>
                <input type="text" id="school" name="school" value="{{ old('school') }}"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors @error('school') border-red-500 @enderror"
                    placeholder="শিক্ষা প্রতিষ্ঠানের পূর্ণ নাম লিখুন" required>
                @error('school')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Grade + Category -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">
                    বয়স <span class="text-red-500">*</span>
                </label>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 relative">

                    <!-- Grade Select -->
                    <div class="relative">
                        <select id="grade" name="grade"
                            class="w-full px-4 py-1 pr-10 border-2 border-gray-200 rounded-lg appearance-none
                       focus:border-brand-green focus:outline-none transition-colors leading-[2.2rem]
                       @error('grade') border-red-500 @enderror"
                            required>

                            <option value="" disabled {{ old('grade') ? '' : 'selected' }}>বয়স নির্বাচন করুন</option>
                            <option value="৪ বছর" {{ old('grade') == '৪ বছর' ? 'selected' : '' }}>৪ বছর</option>
                            <option value="৫ বছর" {{ old('grade') == '৫ বছর' ? 'selected' : '' }}>৫ বছর</option>
                            <option value="৬ বছর" {{ old('grade') == '৬ বছর' ? 'selected' : '' }}>৬ বছর</option>
                            <option value="৭ বছর" {{ old('grade') == '৭ বছর' ? 'selected' : '' }}>৭ বছর</option>
                            <option value="৮ বছর" {{ old('grade') == '৮ বছর' ? 'selected' : '' }}>৮ বছর</option>
                            <option value="৯ বছর" {{ old('grade') == '৯ বছর' ? 'selected' : '' }}>৯ বছর</option>
                            <option value="১০ বছর" {{ old('grade') == '১০ বছর' ? 'selected' : '' }}>১০ বছর</option>
                            <option value="১১ বছর" {{ old('grade') == '১১ বছর' ? 'selected' : '' }}>১১ বছর</option>
                            <option value="১২ বছর" {{ old('grade') == '১২ বছর' ? 'selected' : '' }}>১২ বছর</option>
                            <option value="১৩ বছর" {{ old('grade') == '১৩ বছর' ? 'selected' : '' }}>১৩ বছর</option>
                            <option value="১৪ বছর" {{ old('grade') == '১৪ বছর' ? 'selected' : '' }}>১৪ বছর</option>
                            <option value="১৫ বছর" {{ old('grade') == '১৫ বছর' ? 'selected' : '' }}>১৫ বছর</option>
                        </select>

                        <!-- Custom Arrow -->
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-gray-500">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M6 9l6 6 6-6" />
                            </svg>
                        </span>
                    </div>

                    <!-- Category Display -->
                    <input type="text" id="grade_category"
                        class="w-full px-4 py-1 border-2 border-gray-200 rounded-lg bg-gray-100 text-gray-700"
                        value="" placeholder="বিভাগ" disabled>

                </div>

                @error('grade')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>



            <div class="text-center pt-2">
                <h2 class="inline-block bg-brand-green text-white text-xl font-bold px-6 py-1.5 rounded-md shadow">অভিভাবকের তথ্য</h2>
            </div>
            <!-- Parents Name -->
            <div>
                <label for="parents_name" class="block text-gray-700 font-semibold mb-2">
                    অভিভাবকের নাম <span class="text-red-500">*</span>
                </label>
                <input type="text" id="parents_name" name="parents_name" value="{{ old('parents_name') }}"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors @error('parents_name') border-red-500 @enderror"
                    placeholder="অভিভাবকের এর নাম লিখুন" required>
                @error('parents_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone Numbers Row -->
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label for="parents_phone" class="block text-gray-700 font-semibold mb-2">
                        অভিভাবকের মোবাইল নম্বর <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" id="parents_phone" name="parents_phone" pattern="[0-9]{11}"
                        value="{{ old('parents_phone') }}"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors @error('parents_phone') border-red-500 @enderror"
                        placeholder="01xxxxxxxxx" required
                        oninvalid="this.setCustomValidity('সঠিক ১১ সংখ্যার ফোন নম্বর লিখুন (০১XXXXXXXXX)')"
                        oninput="this.setCustomValidity('')">
                    @error('parents_phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="another_phone" class="block text-gray-700 font-semibold mb-2">
                        বিকল্প মোবাইল নম্বর <span class="text-gray-500 font-normal text-sm">(ঐচ্ছিক)</span>
                    </label>
                    <input type="tel" id="another_phone" name="another_phone" pattern="[0-9]{11}"
                        value="{{ old('another_phone') }}"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors"
                        placeholder="01xxxxxxxxx"
                        oninvalid="this.setCustomValidity('সঠিক ১১ সংখ্যার ফোন নম্বর লিখুন (০১XXXXXXXXX)')"
                        oninput="this.setCustomValidity('')">
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 font-semibold mb-2">
                    ইমেইল <span class="text-gray-500 font-normal text-sm">(ঐচ্ছিক)</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors"
                    placeholder="example@email.com">
            </div>

            <!-- Address -->
            <div>
                <label for="home_address" class="block text-gray-700 font-semibold mb-2">
                    বাসার ঠিকানা <span class="text-red-500">*</span>
                </label>
                <textarea id="home_address" name="home_address" rows="3"
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors resize-none @error('home_address') border-red-500 @enderror"
                    placeholder="সম্পূর্ণ ঠিকানা লিখুন (বাড়ি/গ্রাম, রোড, থানা, জেলা)" required>{{ old('home_address') }}</textarea>
                @error('home_address')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-brand-green hover:bg-green-800 text-white py-4 rounded-lg hover:shadow-xl transform hover:-translate-y-1 transition-all font-bold text-lg">
                রেজিস্ট্রেশন করুন
            </button>
        </form>
        </div>
    </div>

    @else
    <!-- Registration Closed Message -->
    <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8 text-center">
        <div class="mb-6">
            <svg class="w-20 h-20 text-red-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">রেজিস্ট্রেশন সময় শেষ</h2>
            <p class="text-gray-600 text-lg">দুঃখিত, এই প্রতিযোগিতার জন্য রেজিস্ট্রেশন প্রক্রিয়া বর্তমানে বন্ধ রয়েছে।</p>
        </div>

        <!-- Check Registration Form -->
        <div class="mt-8 border-t-2 border-gray-100 pt-8">
            <h3 class="text-xl font-bold text-primary mb-6">আপনার রেজিস্ট্রেশন যাচাই করুন</h3>

            <form method="GET" action="{{ route('registration.check') }}" class="max-w-xl mx-auto">
                <div class="mb-4">
                    <label for="check_phone" class="block text-gray-700 font-semibold mb-2 text-left">
                        অভিভাবকের মোবাইল নম্বর
                    </label>
                    <div class="flex gap-2">
                        <input type="tel" id="check_phone" name="phone" pattern="[0-9]{11}"
                            value="{{ request('phone') }}"
                            class="flex-1 px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-brand-green focus:outline-none transition-colors"
                            placeholder="01xxxxxxxxx" required>
                        <button type="submit"
                            class="bg-brand-green hover:bg-green-800 text-white px-8 py-3 rounded-lg font-bold transition-colors shadow-lg">
                            খুঁজুন
                        </button>
                    </div>
                </div>
            </form>

            <!-- Search Results -->
            @if(isset($registrations) && count($registrations) > 0)
                <div class="mt-8">
                    <h4 class="text-lg font-semibold text-gray-700 mb-4">রেজিস্ট্রেশন তালিকা</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="px-4 py-3 text-gray-600 font-medium">নাম</th>
                                    <th class="px-4 py-3 text-gray-600 font-medium">বয়স</th>
                                    <th class="px-4 py-3 text-gray-600 font-medium">রেজিস্ট্রেশন আইডি</th>
                                    <th class="px-4 py-3 text-gray-600 font-medium text-right">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($registrations as $reg)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium text-gray-800">{{ $reg->name }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $reg->grade }}</td>
                                        <td class="px-4 py-3 text-gray-600 font-mono">{{ $reg->registration_id }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('admit-card.view', ['registrationId' => $reg->registration_id, 'phone' => $reg->parents_phone]) }}"
                                               target="_blank"
                                               class="inline-flex items-center px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors text-sm font-semibold">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                ডাউনলোড
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @elseif(request('phone'))
                <div class="mt-6 p-4 bg-yellow-50 text-yellow-800 rounded-lg">
                    কোন রেজিস্ট্রেশন পাওয়া যায়নি। অনুগ্রহ করে সঠিক মোবাইল নম্বর দিন।
                </div>
            @endif
        </div>
    </div>

    @endif

    <!-- Script -->
    <script>
        const gradeSelect = document.getElementById('grade');
        if (gradeSelect) gradeSelect.addEventListener('change', function() {
            const value = this.value;
            const categoryField = document.getElementById('grade_category');

            const cat1 = ["৪ বছর", "৫ বছর", "৬ বছর"];

            if (cat1.includes(value)) {
                categoryField.value = "গল্প বলবে";
            } else if (value !== "") {
                categoryField.value = "গল্প লিখবে";
            } else {
                categoryField.value = "";
            }
        });
        if (gradeSelect) gradeSelect.dispatchEvent(new Event('change'));
    </script>

    <style>
        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .animate-slideDown {
            animation: slideDown 0.5s ease-out;
        }
    </style>
@endsection
