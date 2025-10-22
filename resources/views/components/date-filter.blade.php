<div class="bg-white shadow rounded-lg p-6 mb-6">
    <h3 class="text-lg font-medium text-gray-900 mb-4">Фильтр по датам</h3>

    <form method="GET" action="{{ route('statuses.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">

        <!-- Date From -->
        <div>
            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">
                Дата от
            </label>
            <input type="datetime-local"
                   id="date_from"
                   name="date_from"
                   value="{{ $filters['date_from'] ?? '' }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Date To -->
        <div>
            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">
                Дата до
            </label>
            <input type="datetime-local"
                   id="date_to"
                   name="date_to"
                   value="{{ $filters['date_to'] ?? '' }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Limit -->
        <div>
            <label for="limit" class="block text-sm font-medium text-gray-700 mb-2">
                Лимит записей
            </label>
            <select id="limit"
                    name="limit"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="50" {{ ($filters['limit'] ?? 100) == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ ($filters['limit'] ?? 100) == 100 ? 'selected' : '' }}>100</option>
                <option value="200" {{ ($filters['limit'] ?? 100) == 200 ? 'selected' : '' }}>200</option>
                <option value="500" {{ ($filters['limit'] ?? 100) == 500 ? 'selected' : '' }}>500</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="flex items-end">
            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Загрузить данные
            </button>
        </div>
    </form>
</div>
