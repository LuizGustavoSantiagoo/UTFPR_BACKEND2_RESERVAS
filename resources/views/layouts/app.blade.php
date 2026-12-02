<x-layouts::app.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>

    @if (session('success') || session('error') || $errors->any())
    <script>
        {{-- espera o Alpine iniciar: antes disso o toast do sidebar ainda não escuta o evento --}}
        document.addEventListener('alpine:initialized', () => {
            @if (session('success'))
            Flux.toast({
                variant: 'success',
                text: @js(session('success'))
            });
            @endif

            @if (session('error'))
            Flux.toast({
                variant: 'danger',
                text: @js(session('error'))
            });
            @endif

            @if ($errors->any())
            Flux.toast({
                variant: 'danger',
                heading: 'Corrija os campos',
                text: @js($errors->first())
            });
            @endif
        });
    </script>
    @endif
</x-layouts::app.sidebar>
