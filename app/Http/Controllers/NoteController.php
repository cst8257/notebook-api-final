<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
  public function index()
	{
		return response()->json(Note::all());
	}

	public function store(Request $request)
	{
		$request->validate([
			'title' => ['required', 'string', 'max:255'],
			'content' => ['required', 'string'],
		]);

		$note = new Note();
		$note->title = $request->title;
		$note->content = $request->content;
		$note->save();

		return response()->json($note, 201);
	}

	public function show(Note $note)
	{
		return response()->json($note);
	}

	public function update(Request $request, Note $note)
	{
		$request->validate([
			'title' => ['sometimes', 'required', 'string', 'max:255'],
			'content' => ['sometimes', 'required', 'string'],
		]);

		$note->title = $request->title;
    $note->content = $request->content;
    $note->save();


		return response()->json($note);
	}

	public function destroy(Note $note)
	{
		$note->delete();

		return response()->json([
			'message' => 'Note deleted successfully.',
		]);
	}
}
