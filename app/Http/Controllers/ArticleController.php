<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\DB;


class ArticleController extends Controller
{
    public function store(Request $request){
        $auth = auth()->user();

        if (!$auth->can('manage_articles')){
            return response()->json([
                'message' => 'You are not allowed to manage articles'
            ]);
        }
        // ['title','publish_date', 'link', 'journal', 'iss_code'];

        $request->validate([
            'title' => 'required',
            'publish_date' => 'required',
            'link' => 'nullable',
            'journal' => 'nullable',
            'iss_code' => 'nullable',
            'authors' => 'required'
        ]);

        DB::beginTransaction();
        
        try {

        $article = Article::create([
            'title' => $request->title,
            'publish_date' => $request->publish_date,
            'link' => $request->link || "",
            'journal' => $request->journal || "",
            'iss_code' => $request->iss_code || "",
        ]);

        // if($article){
            $article_created = $article->authors()->sync($request->authors);

            if ($article_created->content === 'draft'){
                DB::rollBack();
                return response()->message(['message' => 'Cancele: Author registeration Drafts']);
            }
            // if(!$article_created){
            //     return response()->json(['message' => 'Internal Server Error']);
            // }
            DB::commit();
            return response()->json(['message' => "Article Created Successfully."]);
        // }

         }catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'message' =>  'Failed to saved Author.',
            ],500);
        }
        return response()->json(['message' => 'Internal Server Error']);
    }
}
