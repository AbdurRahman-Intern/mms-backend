<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectStep;
use App\Models\User;
use App\Models\StepApproval;


class ProjectController extends Controller
{

   public function index () {
    $projects = Project::all();

    return response()->json([
        'data' => $projects
    ]);
   } 

   public function store(Request $request)
{
    $user = auth()->user();

    if(!$user) {
        return response()->json([
            'message' => 'User not Found!.',
        ]);
    }

    $userId = $user->id;
    $project = Project::create([
        'student_name' => $request->student_name,
        'type' => $request->type,
        // 'supervisor_name' => $request->supervisor_name,
        'department_id' => $request->department_id,
        'created_by' => $userId,
    ]);

    // setup step 5 requirement
    $project->step5_required =
        User::where('role', 'faculty_manager')->count() +
        User::where('role', 'librarian')->count();

    $project->step5_approved_users = [];

    $project->save();

    return response()->json(['message' => 'Project created']);
}

    // public function store(Request $request){
    //     // 1. Create Project
    //     $project  = Project::create([
    //         'type' => $request->type,
    //         'student_name' => $request->student_name,
    //         'supervisor_name' => $request->supervisor_name,
    //         'department_id' => $request->department_id
    //     ]);

    //     // 2. Define Steps

    //     $steps = [
    //         1 => 'Topic Selection',
    //         2 => 'Proposal Approval',
    //         3 => 'Project Approval',
    //         4 => 'Defence',
    //         5 => 'Hard Copy Distribution',
    //         6 => 'Final Upload'
    //     ];

    //     foreach ($steps as $order => $name) {
    //         // 3. Create Step
    //         $step = ProjectStep::create([
    //             'project_id' => $project->id,
    //             'step_name' => $name,
    //             'step_order' => $order,
    //             'status' => $order == 1 ? 'approved' : 'pending',
    //             'approved_at' => $order == 1 ? now() : null,
    //             'is_locked' => $order == 1 ? true : false,
    //         ]);
    //          // 4. Skip approval for step 1 and 6

            
    //         if ($order == 1 ) {
    //             continue;
    //         }
            

    //          // 5. Assign Approvals
    //          //  Steps 2-4 -> faculty managers
    //            if($order >=2 && $order <=4) {
    //                 $users = User::where('department_id', $project->department_id)
    //                        ->where('role', 'faculty_manager')
    //                        ->get();
        
    //                 foreach ($users as $user) {
    //                     StepApproval::create([
    //                     'step_id' => $step->id,
    //                     'user_id' => $user->id,
    //                     'group_type' => 'faculty'
    //                 ]);
    //            }
    //         }

    //         // 5. Faculty + librarian
    //         if ($order == 5) {
    //         // Faculty
    //             $facultyUsers = User::where('department_id', $project->department_id) ->where('role', 'faculty_manager')->get();

    //             foreach ($facultyUsers as $user) {
    //                 StepApproval::create([
    //                     'step_id' => $step->id,
    //                     'user_id' => $user->id,
    //                     'group_type' => 'faculty'
    //                 ]);
    //             }

    //             // Librarians
    //             $librarians = User::where('role', 'librarian')->get();

    //              foreach ($librarians as $user) {
    //                 StepApproval::create([
    //                     'step_id' => $step->id,
    //                     'user_id' => $user->id,
    //                     'group_type' => 'librarian'
    //                 ]);
    //             }
    //         }

    //          if ($order == 6) {
    //              $user = User::where('department_id', $project->department_id)
    //                        ->where('role', 'faculty_manager')
    //                        ->first();
                
    //                   StepApproval::create([
    //                     'step_id' => $step->id,
    //                     'user_id' => $user->id,
    //                     'group_type' => 'faculty'
    //                 ]);

    //          }
    //     }

       

    //     return response()->json([
    //         'message' => 'Project Created Successfully.',
    //         'project' => $project->id
    //     ]);

    // }
}
