<div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
    @if ($title)
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
            {{ $title }}
        </h3>
    @endif

    {{ $slot }}
</div>
