<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        @if (session('success'))
        <div class="alert alert-success text-center text-emerald-600 z-50 relative">
            {{ session('success') }}
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger text-center text-red-700 z-50 relative">
            <ul>
                @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        {{ $slot }}
    </flux:main>
</x-layouts::app.sidebar>