<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ToolsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$tools = DB::select('select id, name, description from tools');   
        $tools = DB::query()->select('id', 'name', 'price','color')->from('tools')->get();
        return response()->json($tools);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'price' => 'nullable|numeric',
            'color' => 'nullable|string',
        ]);

        $tool= DB::table('tools')->insert($validatedData);
        return response()->json($tool, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $tool = DB::table('tools')->where('id', $id)->first();
        if ($tool) {
            return response()->json($tool);
        } else {
            return response()->json(['message' => 'Tool non trovata'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);
        $updated = DB::table('tools')->where('id', $id)->update($validatedData);
        $tool = DB::table('tools')->where('id', $id)->first();
        if ($updated) {
            return response()->json(['message' => 'Tool aggiornata', 'tool' => $tool]);
        } else {
            return response()->json(['message' => 'Tool non trovata'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleted = DB::table('tools')->where('id', $id)->delete();
        if ($deleted) {
            return response()->json(['message' => 'Tool eliminata']);
        } else {
            return response()->json(['message' => 'Tool non trovata'], 404);
        }
    }

//     public function count (){
//         $count_tools = 0;
//      $tools = DB::query()->select('id', 'name', 'price','color')->from('tools')->get();
//      if ($tools) {
// foreach ($tools as $key => $value) {
//     $count_tools++;
// }
          
//         } else {
//             return response()->json(['message' => 'Tool non trovata'], 404);
//         }
//         return $count_tools;
       
        
//     }

   public function count()
    {
        $count = DB::table('tools')->count();
        return response()->json(['count' => $count]);
    }
}
    

 