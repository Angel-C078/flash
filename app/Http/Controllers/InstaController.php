<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;

class InstaController extends Controller
{
    //Methode pour lister et afficher les images et le formulaires des images
    
    function Index(){
        //recuperation liste des images

        $photos = Image::all();

        //dd($photos);

        return view('accueil', compact('photos'));
    }

    /*Methode store():
    parametre Request() "nom", "fichier", "photo" 
    Enregistre dans la table image le nom et l'uri 
    Methode store pour enregistrer une image (photo)
    
    */
      function store(Request $request) {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Récupération du nom et de la photo depuis la requête
        $nom = $request->input('nom');
        $photo = $request->file('photo');

        // Génération d'un nom unique pour l'image
        $imageName = time() . '_' . $photo->getClientOriginalName();

        // Déplacement de l'image vers le dossier public/images
        $photo->move(public_path('images'), $imageName);

        // Création d'une nouvelle instance du modèle Image
        $image = new Image();
        $image->nom = $nom;
        $image->uri = '/images/' . $imageName;

        // Enregistrement de l'image dans la base de données
        $image->save();

        // Redirection vers la page d'accueil avec un message de succès
        return redirect()->route('index')->with('success', 'Image enregistrée avec succès !');
    }
    
}
