<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBlockRequest;
use App\Http\Requests\UpdateBlockRequest;
use App\Models\Block;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BlockController extends Controller
{
    public function index(): View
    {
        $blocks = Block::all();

        return view('pages.blocks.index', compact('blocks'));
    }

    public function store(StoreBlockRequest $request): RedirectResponse
    {
        Block::create($request->validated());

        return redirect()->route('blocks.index')->with('success', 'Item criado!');
    }

    public function toggleStatus(Block $block): RedirectResponse
    {
        Gate::authorize('update', $block);
        $block->status = $block->status === 'active' ? 'inactive' : 'active';
        $block->save();

        return redirect()->route('blocks.index')->with('success', 'Status atualizado!');
    }

    public function update(UpdateBlockRequest $request, Block $block): RedirectResponse
    {
        $block->update($request->validated());

        return back()->with('success', 'Bloco atualizado.');
    }

    public function destroy(Block $block): RedirectResponse
    {
        Gate::authorize('delete', $block);
        if ($block->Place()->exists()) {
            return redirect()->route('blocks.index')
                ->with('error', 'Não é possível apagar um bloco que possui ambientes.');
        }

        $block->delete();

        return redirect()->route('blocks.index')->with('success', 'Bloco deletado!');
    }
}
