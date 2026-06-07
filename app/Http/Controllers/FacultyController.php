<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Faculty;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to See Faculties.'
            ]);
        }

        $faculties = Faculty::all();

        return response()->json([
            'faculties' => $faculties
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to Store Faculty.'
            ]);
        }
        $validated = $request->validate([
            'name' => 'required'
        ]);

        $faculty = Faculty::create($validated);

        if (!$faculty){
            return response()->json([
                'message' => "Faculty Not created"
            ]);
        }

        return response()->json([
            'message' => 'Faculty Created',
            'data' => $faculty
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to See Faculty.'
            ]);
        }

        $faculty = Faculty::findOrFail($id);
        if(!$faculty) {
            return response()->json([
                'message' => 'Faculty is not avalibale'
            ]);
        }

        return response()->json([
            'faculty' => $faculty
        ],200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to delete Faculty.'
            ]);
        }

        $faculty = Faculty::findOrFail($id);
        if(!$faculty) {
            return response()->json([
                'faculty' => "faculty is not avalible"
            ]);
        }

        $validated = $request->validate([
            'name' => 'required'
        ]);

        $updated = $faculty->update($validated);

        if (!$updated){
            return response()->json([
                'message' => 'something went wrong during updaring faculty.'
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
        $user = auth()->user();

        if (!$user->can('manage_users')) {
            return response()->json([
                'message' => 'You are not allowed to delete Faculty.'
            ]);
        }

        $faculty = Faculty::findOrFail($id);
        if(!$faculty) {
            return response()->json([
                'faculty' => "faculty is not avalible"
            ]);
        }

        $deleted = $faculty->delete();
         if (!$deleted){
            return response()->json([
                'message' => 'something went wrong during deleting faculty.'
            ], 403);
        }
        return response()->json([
            'faculty' => 'faculty deleted succuessfully.'
        ],200);
    }
}
