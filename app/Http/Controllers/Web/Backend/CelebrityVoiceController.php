<?php

namespace App\Http\Controllers\Web\Backend;

use Illuminate\Http\Request;
use App\Models\CelebrityVoice;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class CelebrityVoiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CelebrityVoice::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    return '<img src="' . asset($data->image) . '" width="50" height="50" class="img-thumbnail">';
                })
                ->addColumn('type', function ($data) {
                    if ($data->type == "free") {
                        return '<span class="badge bg-success text-white">Free</span>';
                    } else {
                        return '<span class="badge bg-danger text-white">Premium</span>';
                    }
                })
                ->addColumn('audio', function ($data) {
                    if (!empty($data->audio)) {
                        return '<audio controls><source src="' . e(asset($data->audio)) . '" type="audio/mpeg"></audio>';
                    }
                    return 'No Audio Available';
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return ' <a href="' . route('admin.celebrity_voice.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white btn-sm" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a> '
                        . ' <button type="button" class="btn btn-danger btn-sm" title="Delete" onclick="showDeleteConfirm(' . $data->id . ')">
                              <i class="bi bi-trash"></i>
                              </button>';
                })
                ->rawColumns(['image', 'type', 'status', 'action', 'audio'])
                ->make();
        }
        return view('backend.layouts.celebrity-voice.index');
    }

    public function create()
    {
        return view('backend.layouts.celebrity-voice.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:5120',
            'audio' => 'required|mimes:mp3,wav,mp4,ogg,webm,flac,m4a,aac,mka,m4b,m4p,m4v,m4r,m4s,m4t,m4u,m4v,m4d|max:5120',
        ]);

        if($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uploadImage($image, 'celebrity_image');
        }else{
            $imageName = null;
        }

        if($request->hasFile('audio')) {
            $audio = $request->file('audio');
            $audioName = uploadImage($audio, 'celebrity_voice');
        }else{
            $audioName = null;
        }

        CelebrityVoice::create([
            'name' => $request->name,
            'type' => $request->type,
            'image' => $imageName,
            'audio' => $audioName,
        ]);

        return redirect()->route('admin.celebrity_voice.index')->with('t-success', 'Celebrity Voice created successfully.');
    }

    public function edit($id)
    {
        $celebrity_voice = CelebrityVoice::findOrFail($id);
        return view('backend.layouts.celebrity-voice.edit', compact('celebrity_voice'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:5120',
            'audio' => 'mimes:mp3,wav,mp4,ogg,webm,flac,m4a,aac,mka,m4b,m4p,m4v,m4r,m4s,m4t,m4u,m4v,m4d|max:5120',
        ]);

        $celebrity_voice = CelebrityVoice::findOrFail($id);

        if($request->hasFile('image')) {
            $previousImagePath = public_path($celebrity_voice->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
            $image = $request->file('image');
            $imageName = uploadImage($image, 'celebrity_image');
            $celebrity_voice->image = $imageName;
        }else{
            $celebrity_voice->image = $celebrity_voice->image;
        }

        if($request->hasFile('audio')) {
            $previousAudioPath = public_path($celebrity_voice->audio);
            if (file_exists($previousAudioPath)) {
                unlink($previousAudioPath);
            }
            $audio = $request->file('audio');
            $audioName = uploadImage($audio, 'celebrity_voice');
            $celebrity_voice->audio = $audioName;
        }else{
            $celebrity_voice->audio = $celebrity_voice->audio;
        }

        $celebrity_voice->name = $request->name;
        $celebrity_voice->type = $request->type;
        $celebrity_voice->save();

        return redirect()->route('admin.celebrity_voice.index')->with('t-success', 'Celebrity Voice updated successfully.');
    }

    public function status(int $id): JsonResponse {
        $data = CelebrityVoice::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }

   
    public function destroy(int $id): JsonResponse {
        $data = CelebrityVoice::findOrFail($id);
        if(!empty($data->image)) {
            $previousImagePath = public_path($data->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        if(!empty($data->audio)) {
            $previousAudioPath = public_path($data->audio);
            if (file_exists($previousAudioPath)) {
                unlink($previousAudioPath);
            }
        }
        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
