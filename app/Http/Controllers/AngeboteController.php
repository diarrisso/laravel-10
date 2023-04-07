<?php

namespace App\Http\Controllers;

use App\Http\Resources\AngeboteResource;
use App\Models\Angebote;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Redirect;

class AngeboteController extends Controller
{

    use HasFactory;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

         $angebotes =  AngeboteResource::collection(Angebote::with('categories')->get());

        return Inertia::render('Angebote/Index', compact('angebotes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all();
         return Inertia::render('Angebote/Create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
     $request->validate([
            'image' =>['required', 'image'],
            'name' =>['required',  'min:3'],
            'price' =>['required', 'numeric'],
            'categories_id' => ['required'],
        ]);

       if ($request->hasFile('image'))
       {
           $image = $request->file('image')->store('angebotes');
           $angebote = new Angebote();
           $angebote->name = $request->name;
           $angebote->image = $image;
           $angebote->categories_id = $request->categories_id;
           $angebote->price = $request->price;
           $angebote->save();

           return Redirect::route('angebote.index');
       }

       return  Redirect::back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
