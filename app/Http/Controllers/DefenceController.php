<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Defence;

class DefenceController extends Controller
{
    public function storeDefence(Request $request, $id){

        $user = auth()->user();

         // 1. Second we will check that who is approving this step
        if (!$user->can('store_defence')){
            return response()->json([
                'message' => 'You are not allowed to store defence'
            ]);
        }
        // 2. first we will check if the current step is 4 or not 
        $project = Project::findOrFail($id);

        if ($project->current_step != 4) {
            return response()->json([
                'message' => 'Invalid Step'
            ]);
        }

       
      

        // 3. validate the request

        $request->validate([
        'mid_marks' => 'required|integer|min:0|max:20',
        'fnal_marks' => 'required|integer|min:0|max:60',
        'total_marks' => 'required|integer|min:0|max:100',
       ]);

    //    4. create defence

    $defence = Defence::create([
        'project_id' => $project->id,
        'date' => now(),
        'time' => now(),
        'mid_marks' => $request->mid_marks,
        'fnal_marks' => $request->fnal_marks,
        'total_marks' => $request->total_marks
    ]);

    if(!$defence){
        return response()->json([
            'message' => 'Defence cannot created'
        ]);
    }
    // 5. update the project step
    $project->update([
        'current_step' => 5
    ]);

    return response()->json(['message' => 'Defence saved']);
    }
}
