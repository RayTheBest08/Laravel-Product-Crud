<?php

namespace App\Http\Controllers;

use App\Models\Product; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
    $validatedData = $request->validate([
        'name' => 'required|max:100',
        'description' => 'nullable',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:500000000000000', // Règle pour l'image
    ]);

    $data = $request->except('image');
   
    if ($request->hasFile('image')) {
       
        $path = $request->file('image')->store('images/products', 'public');
        $data['image_path'] = $path;
    }

    Product::create($data);

    return redirect()->route('products.index')
                     ->with('success', 'Produit créé avec succès.');


    }

   
    public function show(Product $product)
    {
        
        return view('products.show', compact('product'));
    }

   
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    
    public function update(Request $request, Product $product)
    {
      
    // 1. Validation de toutes les données
       $validatedData = $request->validate([
        'name' => 'required|max:100',
        'description' => 'nullable', // Assurez-vous que la description est là
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validation de l'image
    ]);

    $data = $request->except('image');

    // 2. Gérer le téléchargement de la NOUVELLE image
    if ($request->hasFile('image')) {
        // Optionnel : Supprimer l'ancienne image du disque

         if ($product->image_path){
            Storage::disk('public')->delete($product->image_path);
        }

        // Enregistrer la nouvelle image
        $path = $request->file('image')->store('images/products', 'public');
        $data['image_path'] = $path;
    }
    
    // 3. Mise à jour du produit dans la base de données
    $product->update($data); // Utilise $data pour s'assurer que seuls les champs validés et l'image_path sont inclus

    return redirect()->route('products.index')
                     ->with('success', 'Produit mis à jour avec succès.');

    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produit supprimé avec succès.');
    }
}