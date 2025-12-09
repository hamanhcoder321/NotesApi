<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notes;
use App\Helpers\ApiResponse;

class NotesController extends Controller
{
   public function index()
    {
        $notes = Notes::all();
        return ApiResponse::send(true, $notes, "Fetched successfully");
    }

    // POST /api/notes
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required'
        ]);

        $note = Notes::create([
            'title'   => $request->title,
            'content' => $request->content
        ]);

        return ApiResponse::send(true, $note, "Created successfully");
    }

    // PUT /api/notes/{id}
    public function update(Request $request, $id)
    {
        $note = Notes::find($id);

        if (!$note) {
            return ApiResponse::send(false, null, "Note not found");
        }

        $note->update([
            'title'   => $request->title,
            'content' => $request->content
        ]);

        return ApiResponse::send(true, $note, "Updated successfully");
    }

    // DELETE /api/notes/{id}
    public function destroy($id)
    {
        $note = Notes::find($id);

        if (!$note) {
            return ApiResponse::send(false, null, "Note not found");
        }

        $note->delete();

        return ApiResponse::send(true, null, "Deleted successfully");
    }
}
