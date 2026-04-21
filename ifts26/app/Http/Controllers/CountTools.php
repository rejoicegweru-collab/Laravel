<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class CountTools extends Controller
{

       public function index()
    {
$count_tools = 0;
     $tools = DB::query()->select('id', 'name', 'price','color')->from('tools')->get();
     if ($tools) {
foreach ($tools as $key => $value) {
    $count_tools++;
}
          
        } else {
            return response()->json(['message' => 'Tool non trovata'], 404);
        }
        return $count_tools;
       
        
    }

}


