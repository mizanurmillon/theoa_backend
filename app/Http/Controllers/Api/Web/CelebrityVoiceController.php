<?php
namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
use App\Models\CelebrityVoice;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CelebrityVoiceController extends Controller
{
    use ApiResponse;

    public function getCelebrityVoice(Request $request)
    {
        $query = CelebrityVoice::where('status', 'active');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $data = $query->get();

        if ($data->isEmpty()) {
            return $this->error('Data not found', 404);
        }

        return $this->success($data, 'Data fetched successfully', 200);
    }
}
