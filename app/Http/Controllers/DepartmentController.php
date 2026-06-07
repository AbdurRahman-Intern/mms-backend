<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to See Departments.'
            ],402);
        }
        $departments = Department::all();

        return response()->json([
            'departments' => $departments
        ]);
    }

 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to store department.'
            ],402);
        }
        $validated = $request->validate([
            'name' => 'required',
            'faculty_id' => 'required'
        ]);

        $department = Department::create($validated);

        if (!$department){
              return response()->json([
                'message' => "Department Not created"
            ]);
        }

        return response()->json([
            'message' => 'Department Created',
            'data' => $department
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to see department.'
            ],402);
        }

        $department = Department::findOrFail($id);
        if(!$department) {
            return response()->json([
                'message' => 'Department is not avalibale'
            ]);
        }

        return response()->json([
            'department' => $department
        ],200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to update department.'
            ],402);
        }

        $department = Department::findOrFail($id);
        if(!$department) {
            return response()->json([
                'department' => "department is not avalible"
            ]);
        }

        $validated = $request->validate([
            'name' => 'required',
            'faculty_id' => 'required'
        ]);

        $updated = $department->update($validated);

        if (!$updated){
            return response()->json([
                'message' => 'something went wrong during updaring department.'
            ], 403);
        }

        return response()->json([
            'message' => 'Faculty Updated Successfully.'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $auth_user = auth()->user();

        if (!$auth_user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to delete department.'
            ],402);
        }

        $department = Department::findOrFail($id);
        if(!$department) {
            return response()->json([
                'department' => "department is not avalible"
            ]);
        }

        $deleted = $department->delete();
         if (!$deleted){
            return response()->json([
                'message' => 'something went wrong during deleting department.'
            ], 403);
        }
        return response()->json([
            'department' => 'department deleted succuessfully.'
        ],200);
    }
}
