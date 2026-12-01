<x-layouts::app :title="__('Ambientes')">
    <div class="flex flex-col gap-[5vw]">
        
        <div class="flex flex-row justify-between items-center p-2 border-b">
            <h1 class="font-bold">place</h1>
            <div>
                <flux:modal.trigger name="create-place">
                    <button class="border rounded-lg p-3 bg-emerald-500 hover:bg-emerald-700 text-black">+ Novo Ambiente</button>
                </flux:modal.trigger>
                <flux:modal name="create-place" class="w-full max-w-5xl">
                    <form action="{{ route('place.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <flux:heading size="lg">Novo ambiente</flux:heading>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <flux:select name="block_id" label="Bloco" placeholder="Selecione o bloco">
                                @foreach ($blocks as $block)
                                    <flux:select.option value="{{ $block->id }}" :selected="old('block_id') == $block->id">{{ $block->name }}</flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:select name="parent_id" label="Ambiente pai (opcional)">
                                <flux:select.option value="">Nenhum — é um ambiente</flux:select.option>
                                @foreach ($parents as $parent)
                                    <flux:select.option value="{{ $parent->id }}" :selected="old('parent_id') == $parent->id">{{ $parent->name }}</flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <flux:input name="name" label="Nome" placeholder="Ex.: Laboratório 3" value="{{ old('name') }}" />
                            <flux:input name="type" label="Tipo" placeholder="sala, laboratório, auditório..." value="{{ old('type') }}" />
                            <flux:input name="capacity" label="Capacidade" type="number" min="1" value="{{ old('capacity') }}" />
                        </div>

                        <flux:textarea name="description" label="Descrição" rows="2">{{ old('description') }}</flux:textarea>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <flux:input name="min_advance_minutes" label="Antecedência mínima (min)" type="number" min="0" value="{{ old('min_advance_minutes') }}" />
                            <flux:input name="max_advance_days" label="Antecedência máxima (dias)" type="number" min="1" value="{{ old('max_advance_days') }}" />
                            <flux:input name="max_slots_per_reservation" label="Máx. de horários por reserva" type="number" min="1" value="{{ old('max_slots_per_reservation') }}" />
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <flux:select name="is_reservable" label="Aceita reserva">
                                <flux:select.option value="1">Sim</flux:select.option>
                                <flux:select.option value="0" :selected="old('is_reservable') === '0'">Não</flux:select.option>
                            </flux:select>
                            <flux:select name="is_active" label="Status">
                                <flux:select.option value="1">Ativo</flux:select.option>
                                <flux:select.option value="0" :selected="old('is_active') === '0'">Inativo</flux:select.option>
                            </flux:select>
                            <flux:input name="photos[]" label="Fotos" type="file" accept="image/*" multiple />
                        </div>

                        <div class="flex justify-end gap-2">
                            <flux:modal.close>
                                <flux:button variant="ghost">Cancelar</flux:button>
                            </flux:modal.close>
                            <flux:button type="submit" variant="primary">Salvar</flux:button>
                        </div>
                    </form>
                </flux:modal>
            </div>
        </div>
        
        <div>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Nome</flux:table.column>
                    <flux:table.column>Tipo</flux:table.column>
                    <flux:table.column>Capacidade</flux:table.column>
                    <flux:table.column>Fotos</flux:table.column>
                    <flux:table.column>Status</flux:table.column>
                    <flux:table.column>Ações</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @if ($places)
                        @foreach ($places as $place)
                        <flux:table.row>
                            <flux:table.cell>   {{$place->name}}    </flux:table.cell>
                            <flux:table.cell>   {{$place->type}}    </flux:table.cell>
                            <flux:table.cell>   {{$place->capacity}}    </flux:table.cell>
                            <flux:table.cell>
                                <div class="flex items-center gap-1">
                                    @forelse ($place->photos->take(3) as $photo)
                                        <a href="{{ Storage::url($photo->path) }}" target="_blank" title="{{ $photo->original_name }}">
                                            <img src="{{ Storage::url($photo->path) }}" alt="{{ $photo->original_name }}"
                                                class="size-12 rounded-md object-cover ring-1 ring-zinc-600 transition hover:scale-110">
                                        </a>
                                    @empty
                                        <span class="text-sm text-zinc-500">Sem fotos</span>
                                    @endforelse
                                    @if ($place->photos->count() > 3)
                                        <flux:modal.trigger name="photos-place-{{ $place->id }}">
                                            <button type="button" class="flex size-12 cursor-pointer items-center justify-center rounded-md bg-zinc-700 text-sm font-bold hover:bg-zinc-600">+{{ $place->photos->count() - 3 }}</button>
                                        </flux:modal.trigger>
                                    @endif
                                </div>

                                @if ($place->photos->count() > 3)
                                    <flux:modal name="photos-place-{{ $place->id }}" class="w-full max-w-4xl">
                                        <flux:heading size="lg" class="mb-4">Fotos de {{ $place->name }}</flux:heading>
                                        <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                                            @foreach ($place->photos as $photo)
                                                <div class="flex justify-center flex-col">
                                                    <a href="{{ Storage::url($photo->path) }}" target="_blank" title="{{ $photo->original_name }}">
                                                        <img src="{{ Storage::url($photo->path) }}" alt="{{ $photo->original_name }}"
                                                            class="aspect-video w-full rounded-lg object-cover ring-1 ring-zinc-600 hover:opacity-80">
                                                    </a>
                                                    <form method="POST" action="{{route('place-photos.destroy', $photo)}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="border rounded-lg text-red-500 p-2 border-red-600 hover:text-white hover:bg-red-600 w-full"><i class="fa-regular fa-trash-can"></i></button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </flux:modal>
                                @endif
                            </flux:table.cell>
                            <flux:table.cell> {{$place->is_active ? 'Ativo' : 'Inativo'}}   </flux:table.cell>
                            <flux:table.cell> 
                                <flux:button><i class="fa-solid fa-circle-exclamation" style="color: rgb(255, 212, 59);"></i></flux:button>   
                                <flux:modal.trigger name="edit-place-{{ $place->id }}">
                                    <flux:button><i class="fa-solid fa-pen" style="color: rgb(255, 212, 59);"></i></flux:button>
                                </flux:modal.trigger>

                                <flux:modal name="edit-place-{{ $place->id }}" class="w-full max-w-5xl">
                                    <form action="{{ route('place.update', $place) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                                        @csrf
                                        @method('PUT')

                                        <flux:heading size="lg">Editar {{ $place->name }}</flux:heading>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                            <flux:select name="block_id" label="Bloco">
                                                @foreach ($blocks as $block)
                                                    <flux:select.option value="{{ $block->id }}" :selected="$block->id === $place->block_id">{{ $block->name }}</flux:select.option>
                                                @endforeach
                                            </flux:select>
                                            <flux:select name="parent_id" label="Ambiente pai (opcional)">
                                                <flux:select.option value="">Nenhum — é um ambiente</flux:select.option>
                                                @foreach ($parents as $parent)
                                                    @continue($parent->id === $place->id)
                                                    <flux:select.option value="{{ $parent->id }}" :selected="$parent->id === $place->parent_id">{{ $parent->name }}</flux:select.option>
                                                @endforeach
                                            </flux:select>
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                            <flux:input name="name" label="Nome" value="{{ $place->name }}" />
                                            <flux:input name="type" label="Tipo" value="{{ $place->type }}" />
                                            <flux:input name="capacity" label="Capacidade" type="number" min="1" value="{{ $place->capacity }}" />
                                        </div>

                                        <flux:textarea name="description" label="Descrição" rows="2">{{ $place->description }}</flux:textarea>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                            <flux:input name="min_advance_minutes" label="Antecedência mínima (min)" type="number" min="0" value="{{ $place->min_advance_minutes }}" />
                                            <flux:input name="max_advance_days" label="Antecedência máxima (dias)" type="number" min="1" value="{{ $place->max_advance_days }}" />
                                            <flux:input name="max_slots_per_reservation" label="Máx. de horários por reserva" type="number" min="1" value="{{ $place->max_slots_per_reservation }}" />
                                        </div>

                                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                            <flux:select name="is_reservable" label="Aceita reserva">
                                                <flux:select.option value="1" :selected="$place->is_reservable">Sim</flux:select.option>
                                                <flux:select.option value="0" :selected="! $place->is_reservable">Não</flux:select.option>
                                            </flux:select>
                                            <flux:select name="is_active" label="Status">
                                                <flux:select.option value="1" :selected="$place->is_active">Ativo</flux:select.option>
                                                <flux:select.option value="0" :selected="! $place->is_active">Inativo</flux:select.option>
                                            </flux:select>
                                            <flux:input name="photos[]" label="Nova fotos (opcional)" type="file" accept="image/*" multiple/>
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <flux:modal.close>
                                                <flux:button variant="ghost">Cancelar</flux:button>
                                            </flux:modal.close>
                                            <flux:button type="submit" variant="primary">Salvar</flux:button>
                                        </div>
                                    </form>
                                </flux:modal>
                            </flux:table.cell>
                        </flux:table.row>
                        @endforeach
                    @else
                        <flux:table.cell>Ambientes não encontrados</flux:table.cell>
                    @endif
                </flux:table.rows>
            </flux:table>
        </div>
    </div>

</x-layouts::app>