<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\Quote;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class QuotesController extends Controller
{
    use ApiResponse;

    public function getQuotes(){
        
        $data = Quote::where('day', date('m-d'))->first();

        if(!$data){
            return $this->error('Data not found', 404);
        }   

        return $this->success($data, 'Data fetched successfully', 200);
    }
}
