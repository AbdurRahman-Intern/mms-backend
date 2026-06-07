<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AuthorInfo;
use Illuminate\Support\Facades\DB;

class AuthorInfoController extends Controller
{
    public function index(){}
    public function store(Request $request){
        $user = auth()->user();

        if(!$user->can('manage_articles')){
            return response()->json([
                'message' => 'you are not allowed to manage articles'
            ]);
        }

        DB::beginTransaction();

        try {
            // DB::transaction(function () use ($request) {
                $validated = $request->validate([
                    'name' => 'required',
                    'email' => 'required',
                    'password' => 'required',
                    // 'role' => 'required', 
                    'department_id' => 'required',
                    'whats_app' => 'required',
                    'position' => 'required',
                    'org' => 'required',
                    'city' => 'required',
                    'country' => 'required',
                    'edu_field' => 'required',
                    'edu_degree' => 'required',
                    'edu_uni' => 'required',
                ]);
                 // First create user
                $created_user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => $request->password,
                    'role' => 'author',
                    'department_id' => $request->department_id
                ]);

              
                $info = AuthorInfo::create([
                    'whats_app' => $request->whats_app,
                    'position' => $request->position,
                    'org' => $request->org,
                    'city' => $request->city,
                    'country' => $request->country,
                    'edu_field' => $request->edu_field,
                    'edu_degree' => $request->edu_degree,
                    'edu_uni' => $request->edu_uni,
                    'user_id' => $created_user->id
                ]);
                
                if ($created_user->content === 'draft'){
                    // Decide not to save 
                    DB::rollBack();
                    return response()->message(['message' => 'Cancele: Author registeration Drafts']);
                }
                // Permanentlry save changes
                DB::commit();
                return response()->json([
                    'message' => 'Author Saved Successfully.'
                ]);     
            // });
        } catch (\Exception $e) {
            //The transaction failed and all database changes were automatically rollback
            DB::rollBack();
            return response()->json([
                'message' =>  'Failed to saved Author.'
            ],500);
        }
       
        // Articles 
        //   'publish_date' => 'required',
        //  'link' => 'nullable',
        //  'iss_code' => 'nullable',
        //  'title' => 'required'
        

    }
    public function show($id){
        $user = auth()->user();

        if(!$user->can('manage_articles')){
            return response()->json([
                'message' => 'you are not allowed to manage articles'
            ]);
        }

        $author = AuthorInfo::with('user')->find($id);

        if(!$author){
           return response()->json([
                'message' => 'Author Not Found.'
            ]); 
        }

        return response()->json([
            'data' => $author
        ]);
    }
    public function update(){}
    
    public function destroy($id){
        $user = auth()->user();

        if(!$user->can('manage_articles')){
            return response()->json([
                'message' => 'you are not allowed to manage articles'
            ]);
        }

        $author = AuthorInfo::find($id);

        if(!$author){
           return response()->json([
                'message' => 'Author Not Found.'
            ]); 
        }

        $user_ = User::find($author->user_id);

        if(!$user_) {
            return response()->json([
                'message' => 'User Not Found.'
            ]);
        }
        $deleted_user = $user_->delete();

        if (!$deleted_user){
            return response()->json([
                'message' => 'User Could not delete.'
            ]);
        }
        return response()->json([
            'message' => $author->user_id
        ]);
    }

}
