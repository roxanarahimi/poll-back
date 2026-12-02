<?php

namespace App\Http\Controllers;

use App\Models\CopaLuck;
use App\Models\Province;
use Illuminate\Http\Request;

class CopaLuckController extends Controller
{
    public function getProvinces()
    {
        try {
            $data = Province::orderBy('id')->get();
            return response($data, 200);
        }catch (\Exception $exception){
            return response($exception, 500);
        }
    }
 public function storeLuck(Request $request)
    {
        try {
            $exist = CopaLuck::where('mobile',$request['mobile'])->first();
            if($exist){
                return response(['message'=>'شماره ت قبلا ثبت شده.'],400);
            }else{
                CopaLuck::create($request->all());
                return response(['message'=>'با تشکر، شانست ثبت شد!'], 201);
            }
        }catch (\Exception $exception){
            return response(['message'=>'خطای سرور؛ لطفا دوباره تلاش کن.'], 500);
        }
    }
}
