<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StepApproval;
use App\Models\ProjectStep;
use App\Models\Project;

class ApprovalController extends Controller
{
    // private function updateStepStatus($stepId, $status){
    //     $step = ProjectStep::with('approvals')->findOrFail($stepId);

    //      $step->update([
    //         'status' => $status,
    //         'is_locked' => true,
    //         'approved_at' => now()
    //      ]);
  

    //     $approvals = $step->approvals;

    //     if ($approvals->where('status', 'rejected') ->count() > 0) {
    //         $step->update([
    //             'status' => 'rejected',
    //             'is_locked' => true,
                
    //         ]);

    //         // Also reject Project
    //         $step->project->update([
    //             'status' => 'rejected'
    //         ]);
    //         return;
    //     }

    //     // Step 5
    //     if ($step->order == 5) {
    //         $faculty_manager = $approvals->where('group_type', 'faculty_manager');
    //         $librarian = $approvals->where('group_type', 'librarian');


    //         $facultyApproved = $faculty_manager->where('status', 'approved')->count();
    //         $librarianApproved = $librarian->where('status', 'approved');

    //         $faculty_managerTotal = $faculty_manager->count();

    //         $facultyMajority = $facultyApproved >= ceil($faculty_managerTotal / 2);

    //         if ($facultyMajority && $librarianApproved) {
    //             $step->update([
    //                 'status' => 'approved',
    //                 'is_locked' => true,
    //                 'approved_at' => now()
    //             ]);
    //         }

    //         return;
    //     }


    // }

    // public function approve(Request $request, $id){
    //     $approval = StepApproval::findOrFail($id);

    //     $fakeUserId = 6; //testing

    //     // User Check

    //     if ($approval->user_id != $fakeUserId){
    //         return response()->json([
    //             'message'=> 'unauthorized'
    //         ],403);
    //     }

    //     $step = $approval->step;
    //     $previous_step = $step->project->steps() -> where('step_order', $step->step_order - 1)->first();

    //     if ($previous_step && $previous_step->status != 'approved'){
    //      return response()->json([
    //         'message' => 'Previous Step not completed yet!'
    //      ], 403);   
    //     }



    //     // Prevent Double action
    //     if ($approval->status !='pending'){
    //         return response()->json(['message'=> 'Already Processed']);
    //     }

    //     // 1. Update Approval 
    //     $approval->update([
    //         'status' => $request->status, //approved or rejected,
    //         'approved_at' => now()
    //     ]);

    //     // Recalculate Step
    //     $this->updateStepStatus($approval->step_id, $approval->status);

    //     return response()->json([
    //         'message' => "Action Recorded Successfully."
    //     ]);
    // }

// public function approve(Request $request, $id)
// {
//     $project = Project::findOrFail($id);
//     $user = auth()->user();
//     $requested_step = $request->step;

//     //  block completed
//     if ($project->status === 'completed') {
//         return response()->json(['message' => 'Project already completed.'], 400);
//     }

//     $step = $project->current_step;

  

//     // STEP 1–4  creator only
//     if ($step >= 1 && $step <= 4) {
//         if ($requested_step < $step || $requested_step == $step) {
//             return response()->json(['message' => "Step is Processed Already."], 400);   
//         }

//         if ($requested_step > $step + 1) {
//             return response()->json(['message' => "Is not Allowed Yet."], 400);
//         }

//         if ($user->id !== $project->created_by) {
//             return response()->json(['message' => 'Only creator allowed'], 403);
//         }

//         $project->increment('current_step');
//     }

//     // STEP 5  ALL must approve
//     elseif ($step == 5) {

//         if (!in_array($user->role, ['faculty_manager', 'librarian'])) {
//             return response()->json(['message' => 'Not allowed'], 403);
//         }

//         $approved = $project->step5_approved_users ?? [];

//         //  prevent duplicate
//         if (in_array($user->id, $approved)) {
//             return response()->json(['message' => 'Already approved'], 400);
//         }

//         $approved[] = $user->id;

//         $project->step5_approved_users = $approved;
//         $project->step5_current = count($approved);

//         //  move forward ONLY when all approved
//         if ($project->step5_current >= $project->step5_required) {
//             $project->current_step = 6;
//         }

//         $project->save();
//     }

//     // STEP 6 manager only
//     elseif ($step == 6) {

//         if ($user->id !== $project->created_by) {
//             return response()->json(['message' => 'Only creator Allowed'], 403);
//         }

//         $project->update([
//             'current_step' => 6,
//             'status' => 'completed'
//         ]);
//     }

//     return response()->json([
//         'message' => 'Step approved',
//         'current_step' => $project->current_step
//     ]);
// }

public function approve (Request $request, $id) {
    $project = Project::findOrFail($id);
    $user = auth()->user();
    $step = $request->step;

    if(!$user->can('approve_project_workflow')){
        return response()->json([
            'message' => "You are not allowed to this"
        ]);
    }

    //  block completed
    if ($project->status === 'completed') {
        return response()->json([
            'message' => 'Project already completed'
        ], 400);
    }

     if ($step >= 1 && $step <= 3) {

        if ($user->id !== $project->created_by  ) {
            return response()->json([
                'message' => 'Unauthorized '
            ], 403);
        }
     

    if ($step > $project->current_step || $step < $project->current_step) {
        return response()->json([
            'message' => 'You Select Wrong Step'
        ]);
    }

        $project->increment('current_step');
    }

    elseif ($step == 4) {
        return response()->json([
            'message' => 'Use defence endpoint for this step'
        ], 400);
    }

    elseif ($step == 5 && $project->current_step == 5) {

    // ensure the the 4th step is completed 
        if ($project->current_step != 5) {
              return response()->json([
                'message' => 'Step 5 is not Allowed yet'
            ], 403);
        }

        if (!in_array($user->role, ['faculty_manager', 'librarian'])) {
            return response()->json([
                'message' => 'Not allowed'
            ], 403);
        }

        // ensure array
        $approved = $project->step5_approved_users ?: [];

        if (!is_array($approved)) {
            $approved = json_decode($approved, true) ?? [];
        }

        // prevent duplicate
        if (in_array($user->id, $approved)) {
            return response()->json([
                'message' => 'Already approved'
            ], 400);
        }

        //  add approval
        $approved[] = $user->id;

        $project->step5_approved_users = $approved;
        $project->step5_current = count($approved);

        //  move forward when all approved
        if ($project->step5_current >= $project->step5_required) {
            $project->current_step = 6;
        }

        $project->save();
    }

    elseif ($step == 6) {
        return response()->json([
            'message' => 'Use final upload endpoint'
        ], 400);
    }

    else {
        return response()->json([
            'message' => 'Invalid step'
        ], 400);
    }

    return response()->json([
        'message' => 'Step processed successfully',
        'current_step' => $project->current_step
    ]);
 }
}
