<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">

            <a href="{{ route('blocks.index') }}">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 flex justify-center flex-col items-center">
                    <i class="fa-solid fa-boxes-stacked text-5xl" style="color: rgb(112, 112, 112);"></i>
                    <h2 class="font-bold">Blocos</h2>    
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 hover:stroke-gray-800" />
            </div>
            </a>

            <a href="{{ route('place.index') }}">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 flex justify-center flex-col items-center">
                    <i class="fa-regular fa-building text-5xl" style="color: rgb(112, 112, 112);"></i>    
                    <h2 class="font-bold">Ambientes</h2>
                    <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 hover:stroke-gray-800" />
                </div>
            </a>

            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 hover:stroke-gray-800" />
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20 hover:stroke-gray-800" />
        </div>
    </div>
</x-layouts::app>
