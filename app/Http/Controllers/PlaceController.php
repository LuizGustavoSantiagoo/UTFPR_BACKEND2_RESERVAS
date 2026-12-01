<?php

namespace App\Http\Controllers;

use App\Models\Block;
use App\Models\Place;
use App\Models\PlacePhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $places = Place::all();
        $blocks = Block::all();
        $parents = Place::place()->orderBy('name')->get();

        return view('pages.place.index', compact('places', 'blocks', 'parents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'block_id' => ['required', 'integer', 'exists:block,id'],
            'parent_id' => ['nullable', 'integer', 'exists:place,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'min_advance_minutes' => ['nullable', 'integer', 'min:0'],
            'max_advance_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'max_slots_per_reservation' => ['nullable', 'integer', 'min:1', 'max:127'],
            'is_reservable' => ['boolean'],
            'is_active' => ['boolean'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'block_id.required' => 'Selecione o bloco.',
            'block_id.exists' => 'O bloco selecionado não existe.',
            'parent_id.exists' => 'O ambiente pai selecionado não existe.',
            'name.required' => 'Informe o nome do lugar.',
            'name.max' => 'O nome deve ter no máximo 255 caracteres.',
            'type.required' => 'Informe o tipo do lugar.',
            'capacity.integer' => 'A capacidade deve ser um número inteiro.',
            'capacity.min' => 'A capacidade deve ser de pelo menos 1.',
            'max_advance_days.max' => 'A antecedência máxima não pode passar de 365 dias.',
            'photos.max' => 'Envie no máximo 5 fotos.',
            'photos.*.mimes' => 'Apenas arquivos jpg,jpeg,png são aceitos.',
            'photos.*.max' => 'Cada foto pode ter no máximo 2 MB.',
        ]);

        unset($validated['photos']);
        $validated['created_by'] = auth()->id();

        $place = Place::create($validated);
        if ($place) {
            $place->addPhotos($request->file('photos', []));
        }

        return redirect()->route('place.index')
            ->with('success', 'Lugar cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Place $place)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Place $place)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Place $place)
    {
        $validated = $request->validate([
            'block_id' => ['required', 'integer', 'exists:block,id'],
            'parent_id' => ['nullable', 'integer', 'exists:place,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'min_advance_minutes' => ['nullable', 'integer', 'min:0'],
            'max_advance_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'max_slots_per_reservation' => ['nullable', 'integer', 'min:1', 'max:127'],
            'is_reservable' => ['boolean'],
            'is_active' => ['boolean'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'block_id.required' => 'Selecione o bloco.',
            'block_id.exists' => 'O bloco selecionado não existe.',
            'parent_id.exists' => 'O ambiente pai selecionado não existe.',
            'name.required' => 'Informe o nome do lugar.',
            'name.max' => 'O nome deve ter no máximo 255 caracteres.',
            'type.required' => 'Informe o tipo do lugar.',
            'capacity.integer' => 'A capacidade deve ser um número inteiro.',
            'capacity.min' => 'A capacidade deve ser de pelo menos 1.',
            'max_advance_days.max' => 'A antecedência máxima não pode passar de 365 dias.',
            'photos.max' => 'Envie no máximo 5 fotos.',
            'photos.*.mimes' => 'Apenas arquivos jpg,jpeg,png são aceitos.',
            'photos.*.max' => 'Cada foto pode ter no máximo 2 MB.',
        ]);

        unset($validated['photos']);
        $ambiente = Place::where('id', $place->id)->first();

        $ambiente->update($validated);
        $place->addPhotos($request->file('photos', []));

        return redirect()->route('place.index')->with('success', 'Editado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyPhoto(PlacePhoto $photo)
    {
        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()->route('place.index')->with('success', 'Foto Apagada com sucesso!');
    }
}
