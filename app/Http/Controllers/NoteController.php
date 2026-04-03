<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NoteType;
use App\Models\FieldsList;
use App\Models\DeferralCodeMatrix;

class NoteController extends Controller {
    public function notetype() {
        $notetypes = FieldsList::select('*')->where('type','note_type')->orderBy('id','desc')->get();
        // $notetypes = NoteType::select('*')->orderBy('id','desc')->get();
        return view('note.notetypelist',compact('notetypes'));
    }

    public function addnotetype() {
        $codes = DeferralCodeMatrix::where('is_active','1')->latest()->get();
        return view('note.addnotetype', compact('codes'));
    }

    public function storenotetype(Request $request) {
        $input = $request->all();
        $addNote = new FieldsList;
        $addNote->name = $request->input('name');
        $addNote->deferral_code_matrix_id = $request->input('deferralCodeId');
        $addNote->type = 'note_type';
        $addNote->save();
        return redirect()->route('note.notetype')->with('success', 'Note type added successfully');
    }

    public function updatenotetype(Request $request) {
        $data = $request->all();

        try {
            $notetype = FieldsList::find($request->id);
            if ($notetype) {
                $notetype->update([
                    'name' => $data['name'],
                    'deferral_code_matrix_id' => $data['deferralCodeId'],
                ]);

                return redirect()->route('note.notetype')->with('success', 'Note type updated successfully');
            } else {
                return redirect()->route('note.notetype')->with('error', 'Note type not found');
            }
        } catch (\Exception $e) {
            return redirect()->route('note.notetype')->with('error', 'Error updating note type: ' . $e->getMessage());
        }
    }

    public function editnotetype(Request $request,$id) {
        $notetype = FieldsList::find($id);
        $codes = DeferralCodeMatrix::where('is_active','1')->latest()->get();
        if ($notetype) {
            return view('note.editnotetype', compact('notetype', 'codes'));
        }
        return redirect()->route('note.notetype')->with('error', 'Note type not found');
    }

    public function deletenotetype(Request $request) {
        // echo "<pre>";print_r($request->all());die;
       $data = $request->validate([
            'id' => 'required|exists:fields_list,id',
        ]);

        $NoteType = FieldsList::find($data['id']);
        if ($NoteType) {
            $NoteType->delete();
            return redirect()->route('note.notetype')->with('success', 'Note type deleted successfully');
        }
        return redirect()->route('note.notetype')->with('error', 'Note type not found');
    }

    public function index() {
    }

    public function create() {
    }

    public function store(Request $request) {
    }

    public function show($id) {
    }

    public function edit($id) {
    }

    public function update(Request $request, $id) {
    }

    public function destroy($id) {
    }
}