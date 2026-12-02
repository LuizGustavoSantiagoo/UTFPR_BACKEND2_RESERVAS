<x-layouts::app :title="__('Blocos')">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold">
                Blocos
            </h2>
            <h3 class="font-bold">
                Gerencie os blocos da universidade
            </h3>
        </div>
        <div>
            @can('create', App\Models\Block::class)
            <flux:modal.trigger name="create-block">
                <button class="bg-white hover:bg-gray-400 text-zinc-950 hover:text-white rounded-lg px-3 py-2">+ Novo bloco</button>
            </flux:modal.trigger>
            @endcan
            <flux:modal name="create-block" class="w-full max-w-lg">
                <form action="{{ route('blocks.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <flux:heading size="lg">Novo bloco</flux:heading>
                        <flux:subheading>Preencha os dados do bloco.</flux:subheading>
                    </div>

                    <flux:input name="name" label="Nome" :value="old('name')" />

                    <flux:select name="status" label="Status">
                        <flux:select.option value='active'>Ativo</flux:select.option>
                        <flux:select.option value='inactive'>Inativo</flux:select.option>
                    </flux:select>

                    <flux:textarea name="description" label="Descrição" />

                    <div class="flex justify-end gap-2">
                        <flux:modal.close>
                            <flux:button variant="filled">Cancelar</flux:button>
                        </flux:modal.close>

                        <flux:button type="submit" variant="primary">Salvar</flux:button>
                    </div>
                </form>
            </flux:modal>
        </div>
    </div>

    <div class="mt-6 w-[90%] mx-auto">
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Id</flux:table.column>
                <flux:table.column>Nome</flux:table.column>
                <flux:table.column>Description</flux:table.column>
                <flux:table.column>Ativo</flux:table.column>
                <flux:table.column>Ação</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($blocks as $block )
                <flux:table.row>

                    <flux:table.cell class="max-w-1">{{ $block->id }}</flux:table.cell>

                    <flux:table.cell class="">{{ $block->name }}</flux:table.cell>

                    <flux:table.cell class="py-0 overflow-hidden">
                        {{ $block->description }}
                    </flux:table.cell>

                    <flux:table.cell class="py-0 overflow-hidden">
                        @can('update', $block)
                        <form action="{{ route('blocks.toggle-status', $block) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <flux:switch :checked="$block->status === 'active'" onchange="this.closest('form').submit()" class="bg-red-600" />
                        </form>
                        @else
                        {{ $block->status === 'active' ? 'Ativo' : 'Inativo' }}
                        @endcan
                    </flux:table.cell>

                    <flux:table.cell variant="strong" class="flex flex-row gap-3">

                        @can('update', $block)
                        <flux:modal.trigger name="edit-block">
                            <button type="submit" class="border rounded-lg text-amber-400 p-2 border-amber-400 hover:text-white"><i class="fa-solid fa-pen"></i></button>
                        </flux:modal.trigger>
                        @endcan

                        <flux:modal name="edit-block" class="w-full max-w-lg">
                            <form action="{{ route('blocks.update', $block) }}" method="POST" class="space-y-6">
                                @method('PUT')
                                @csrf

                                <div>
                                    <flux:heading size="lg">Editar {{ $block->name }}</flux:heading>
                                </div>

                                <flux:input name="name" label="Nome" :value="old('name', $block->name)" />

                                <flux:select name="status" label="Status">
                                    <flux:select.option value='active'>Ativo</flux:select.option>
                                    <flux:select.option value='inactive'>Inativo</flux:select.option>
                                </flux:select>

                                <flux:textarea name="description" label="Descrição">{{ $block->description }}</flux:textarea>

                                <div class="flex justify-end gap-2">
                                    <flux:modal.close>
                                        <flux:button variant="filled">Cancelar</flux:button>
                                    </flux:modal.close>

                                    <flux:button type="submit" variant="primary">Salvar</flux:button>
                                </div>
                            </form>
                        </flux:modal>

                        @can('delete', $block)
                        <form action="{{ route('blocks.destroy', $block) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="border rounded-lg text-red-600 p-2 border-red-600 hover:text-white"><i class="fa-regular fa-trash-can"></i></button>
                        </form>
                        @endcan

                    </flux:table.cell>

                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell variant="strong">Sem blocos cadastrados</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </div>
</x-layouts::app>