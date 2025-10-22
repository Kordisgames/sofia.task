<div class="bg-white shadow rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Статусы лидов</h3>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Статус
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        FTD
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @if(isset($error))
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-red-500">
                            {{ $error }}
                        </td>
                    </tr>
                @elseif(empty($statuses))
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            Нет данных для отображения
                        </td>
                    </tr>
                @else
                    @foreach($statuses as $status)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $status['id'] ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $status['email'] ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $status['status'] === 'new' ? 'bg-blue-100 text-blue-800' : ($status['status'] === 'active' ? 'bg-green-100 text-green-800' : ($status['status'] === 'converted' ? 'bg-purple-100 text-purple-800' : ($status['status'] === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                    {{ $status['status'] ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $status['ftd'] ?? '0' }}
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                {{ count($statuses ?? []) }} записей
            </div>
            <div class="text-sm text-gray-500">
                Обновлено: {{ now()->format('d.m.Y H:i:s') }}
            </div>
        </div>
    </div>
</div>
