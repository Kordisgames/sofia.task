<form action="{{ route('leads.store') }}" method="POST" class="space-y-6">
    @csrf

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Создание нового лида</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- First Name -->
            <div>
                <label for="firstName" class="block text-sm font-medium text-gray-700 mb-2">
                    Имя <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="firstName"
                       name="firstName"
                       value="{{ old('firstName') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('firstName') border-red-500 @enderror"
                       required>
                @error('firstName')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Last Name -->
            <div>
                <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">
                    Фамилия <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       id="lastName"
                       name="lastName"
                       value="{{ old('lastName') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('lastName') border-red-500 @enderror"
                       required>
                @error('lastName')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email <span class="text-red-500">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('email') border-red-500 @enderror"
                       required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Телефон <span class="text-red-500">*</span>
                </label>
                <input type="tel"
                       id="phone"
                       name="phone"
                       value="{{ old('phone') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('phone') border-red-500 @enderror"
                       required>
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Country Code -->
            <div>
                <label for="countryCode" class="block text-sm font-medium text-gray-700 mb-2">
                    Страна
                </label>
                <select id="countryCode"
                        name="countryCode"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    @foreach(\App\Enums\Countries::getOptions() as $code => $name)
                        <option value="{{ $code }}" {{ old('countryCode', 'GB') == $code ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Additional Fields -->
        <div class="mt-6 space-y-4">
            <h3 class="text-lg font-medium text-gray-900">Дополнительные поля</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Click ID -->
                <div>
                    <label for="clickId" class="block text-sm font-medium text-gray-700 mb-2">
                        Click ID
                    </label>
                    <input type="text"
                           id="clickId"
                           name="clickId"
                           value="{{ old('clickId') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Custom 1 -->
                <div>
                    <label for="custom1" class="block text-sm font-medium text-gray-700 mb-2">
                        Custom 1
                    </label>
                    <input type="text"
                           id="custom1"
                           name="custom1"
                           value="{{ old('custom1') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Custom 2 -->
                <div>
                    <label for="custom2" class="block text-sm font-medium text-gray-700 mb-2">
                        Custom 2
                    </label>
                    <input type="text"
                           id="custom2"
                           name="custom2"
                           value="{{ old('custom2') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <!-- Quiz Answers -->
            <div>
                <label for="quizAnswers" class="block text-sm font-medium text-gray-700 mb-2">
                    Quiz Answers
                </label>
                <textarea id="quizAnswers"
                          name="quizAnswers"
                          rows="3"
                          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('quizAnswers') }}</textarea>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="mt-8 flex justify-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Создать лид
            </button>
        </div>
    </div>
</form>
