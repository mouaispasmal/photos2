<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Models\Photo;
use Illuminate\Http\Request;

class TagController extends Controller
{
    // Associe un tag à une photo
    public function attachToPhoto(Request $request, $photoId)
    {
        $photo = Photo::findOrFail($photoId);
        $tagId = $request->input('tag'); // Get the tag ID from the form

        // Ensure the tag exists before attaching it
        $tag = Tag::findOrFail($tagId);

        // Attach the tag to the photo
        $photo->tags()->attach($tagId);

        return back()->with('success', 'Tag ajouté à la photo !');
    }


    // Dissocie un tag d'une photo
    public function detachFromPhoto($photoId, $tagId)
    {
        $photo = Photo::findOrFail($photoId);
        $photo->tags()->detach($tagId);

        return back()->with('success', 'Tag retiré de la photo !');
    }
}
