<x-app-layout title="Статусы лидов">
    <x-date-filter :filters="$filters ?? []" />
    <x-status-table :statuses="$statuses ?? []" :error="$error ?? null" />
</x-app-layout>
