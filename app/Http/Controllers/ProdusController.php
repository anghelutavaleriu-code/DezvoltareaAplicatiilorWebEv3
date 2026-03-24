<?php

namespace App\Http\Controllers;

use App\Models\Produs;
use App\Models\Imagine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProdusController extends Controller
{
    // ---------------------------------------------------------------
    // GET /produse  — list all products
    // ---------------------------------------------------------------
    public function index()
    {
        $produse = Produs::with('imagine')->latest()->paginate(10);

        return view('produse.index', compact('produse'));
    }

    // ---------------------------------------------------------------
    // GET /produse/create  — show create form
    // ---------------------------------------------------------------
    public function create()
    {
        return view('produse.create');
    }

    // ---------------------------------------------------------------
    // POST /produse  — store new product (with optional image upload)
    // ---------------------------------------------------------------
    public function store(Request $request)
    {
        $data = $request->validate([
            'nume'       => 'required|string|max:255',
            'pret'       => 'required|numeric|min:0',
            'cantitate'  => 'required|integer|min:0',
            'producator' => 'required|string|max:255',
            'nota'       => 'required|integer|between:1,5',
            'imagine'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $imagineId = null;

        if ($request->hasFile('imagine') && $request->file('imagine')->isValid()) {
            $filename  = $request->file('imagine')->store('imagini', 'public');
            $imagine   = Imagine::create(['imagine' => basename($filename)]);
            $imagineId = $imagine->id;
        }

        Produs::create([
            'nume'       => $data['nume'],
            'pret'       => $data['pret'],
            'imagine_id' => $imagineId,
            'cantitate'  => $data['cantitate'],
            'producator' => $data['producator'],
            'nota'       => $data['nota'],
        ]);

        return redirect()->route('produse.index')
                         ->with('success', 'Produsul a fost adăugat cu succes.');
    }

    // ---------------------------------------------------------------
    // GET /produse/{produs}  — show single product
    // ---------------------------------------------------------------
    public function show(Produs $produs)
    {
        $produs->load('imagine');
        return view('produse.show', compact('produs'));
    }

    // ---------------------------------------------------------------
    // GET /produse/{produs}/edit  — show edit form
    // ---------------------------------------------------------------
    public function edit(Produs $produs)
    {
        return view('produse.edit', compact('produs'));
    }

    // ---------------------------------------------------------------
    // PUT /produse/{produs}  — update product
    // ---------------------------------------------------------------
    public function update(Request $request, Produs $produs)
    {
        $data = $request->validate([
            'nume'       => 'required|string|max:255',
            'pret'       => 'required|numeric|min:0',
            'cantitate'  => 'required|integer|min:0',
            'producator' => 'required|string|max:255',
            'nota'       => 'required|integer|between:1,5',
            'imagine'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        if ($request->hasFile('imagine') && $request->file('imagine')->isValid()) {
            // Delete old image if exists
            if ($produs->imagine) {
                Storage::disk('public')->delete('imagini/' . $produs->imagine->imagine);
                $oldImagine = $produs->imagine;
                $produs->imagine_id = null;
                $produs->saveQuietly();
                $oldImagine->delete();
            }

            $filename  = $request->file('imagine')->store('imagini', 'public');
            $imagine   = Imagine::create(['imagine' => basename($filename)]);
            $data['imagine_id'] = $imagine->id;
        }

        $produs->update([
            'nume'       => $data['nume'],
            'pret'       => $data['pret'],
            'imagine_id' => $data['imagine_id'] ?? $produs->imagine_id,
            'cantitate'  => $data['cantitate'],
            'producator' => $data['producator'],
            'nota'       => $data['nota'],
        ]);

        return redirect()->route('produse.index')
                         ->with('success', 'Produsul a fost actualizat.');
    }

    // ---------------------------------------------------------------
    // DELETE /produse/{produs}  — delete product
    // ---------------------------------------------------------------
    public function destroy(Produs $produs)
    {
        if ($produs->imagine) {
            Storage::disk('public')->delete('imagini/' . $produs->imagine->imagine);
            $imagine = $produs->imagine;
            $produs->imagine_id = null;
            $produs->saveQuietly();
            $imagine->delete();
        }

        $produs->delete();

        return redirect()->route('produse.index')
                         ->with('success', 'Produsul a fost șters.');
    }

    // ---------------------------------------------------------------
    // GET /api/produse  — JSON list of all products
    // ---------------------------------------------------------------
    public function apiIndex()
    {
        $produse = Produs::with('imagine')->latest()->get();

        return response()->json(
            $produse->map(fn (Produs $p) => [
                'id'         => $p->id,
                'nume'       => $p->nume,
                'pret'       => (float) $p->pret,
                'cantitate'  => $p->cantitate,
                'producator' => $p->producator,
                'nota'       => $p->nota,
                'imagine'    => $p->imagine ? [
                    'id'         => $p->imagine->id,
                    'imagine'    => $p->imagine->imagine,
                    'url'        => $p->imagine->url,
                    'created_at' => $p->imagine->created_at,
                    'updated_at' => $p->imagine->updated_at,
                ] : null,
                'created_at' => $p->created_at,
                'updated_at' => $p->updated_at,
            ])
        );
    }
}
