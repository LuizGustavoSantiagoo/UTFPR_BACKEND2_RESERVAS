<?php

namespace App\Http\Controllers;

use App\Models\Block;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlockController extends Controller
{
    public function index(): View
    {
        $blocks = Block::all();

        return view('pages.blocks.index', compact('blocks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validate = $request->validate([
            'name' => 'required',
            'status' => 'required',
            'description' => 'nullable',
        ],
            [
                'name.required' => 'O nome não pode estar vazio!',
                'status.required' => 'O block precisade um status',
            ]);

        Block::create($validate);

        return redirect()->route('blocks.index')->with('success', 'Item criado!');
    }

    public function toggleStatus(Block $block): RedirectResponse
    {
        $block->status = $block->status === 'active' ? 'inactive' : 'active';
        $block->save();

        return redirect()->route('blocks.index')->with('success', 'Status atualizado!');
    }

    public function update(Request $request, Block $block): RedirectResponse
    {
        $validate = $request->validate([
            'name' => 'required',
            'status' => 'required',
            'description' => 'nullable',
        ],
            [
                'name.required' => 'O nome não pode estar vazio!',
                'status.required' => 'O block precisade um status',
            ]);

        $block->update($validate);

        return back()->with('success', 'Bloco atualizado.');
    }

    public function destroy(Block $block): RedirectResponse
    {
        if ($block->delete()) {
            return redirect()->route('blocks.index')->with('success', 'Bloco deletado!');
        } else {
            return redirect()->route('blocks.index')->with('error', 'Erro ao apagar bloco!');
        }
    }
}
