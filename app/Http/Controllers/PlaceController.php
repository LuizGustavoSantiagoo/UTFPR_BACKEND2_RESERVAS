<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlaceRequest;
use App\Http\Requests\UpdatePlaceRequest;
use App\Models\Block;
use App\Models\Place;
use App\Models\PlacePhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $places = Place::all();
        $blocks = Block::all();
        $parents = Place::place()->orderBy('name')->get();

        return view('pages.place.index', compact('places', 'blocks', 'parents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePlaceRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        unset($validated['photos']);
        $validated['created_by'] = auth()->id();

        $place = Place::create($validated);
        $place->addPhotos($request->file('photos', []));

        return redirect()->route('place.index')
            ->with('success', 'Lugar cadastrado com sucesso.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePlaceRequest $request, Place $place): RedirectResponse
    {
        $validated = $request->validated();
        unset($validated['photos']);

        $place->update($validated);
        $place->addPhotos($request->file('photos', []));

        return redirect()->route('place.index')->with('success', 'Editado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyPhoto(PlacePhoto $photo): RedirectResponse
    {
        Gate::authorize('update', $photo->Place);

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return redirect()->route('place.index')->with('success', 'Foto Apagada com sucesso!');
    }
}
