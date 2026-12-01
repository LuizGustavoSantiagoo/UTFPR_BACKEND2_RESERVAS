<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>

    <flux:toast />

    @if (session('success') || session('error') || $errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                @if (session('success'))
                    Flux.toast({ variant: 'success', text: @js(session('success')) });
                @endif

                @if (session('error'))
                    Flux.toast({ variant: 'danger', text: @js(session('error')) });
                @endif

                @if ($errors->any())
                    Flux.toast({ variant: 'danger', heading: 'Corrija os campos', text: @js($errors->first()) });
                @endif
            });
        </script>
    @endif
</x-layouts::app.sidebar>