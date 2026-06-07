<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinalPdfFileController extends Controller
{


    public function storeFinalFile(Request $request, $id) {
        $user = auth()->user();

           
        if (!$user->can('upload_final_pdf') != $project->created_by){
            return response()->json([
                'message' => "You are not allowed to upload file."
            ], 403);
        }

        $project = Project::findOrFail($id);

        if($project->current_step != 6) {
            return response()->json([
                'message' => "Invalid Step"
            ], 403); 
        }


        $request->validate([
            'file' => 'required|file|mimes:pdf'
        ]);

        // Prevent Duplicate
        $exists = File::where('project_id',$id)->where('type', 'final')->exists();

        if ($exists) {
            return response()->json(['message' => 'Already uploaded'], 400);
        }

        // Store The file 

        $path = $request->file('file')->store('finals');

        $project->update([
        'status' => 'completed',
        'current_step' => 7
        ]);


        return response()->json(['message' => 'Final uploaded']);

    }
}
