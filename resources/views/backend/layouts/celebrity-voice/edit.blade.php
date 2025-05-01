@extends('backend.app')

@section('title', 'Create Celebrity Voice')

@push('style')
    <style>
        audio {
            width: 100%;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
@endpush

@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Celebrity Voice </li>
                    <li class="breadcrumb-item text-muted"> Create </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card-style mb-4">
                    <div class="card card-body">
                        <form method="POST" action="{{ route('admin.celebrity_voice.update', $celebrity_voice->id) }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="input-style-1 mt-4">
                                <label for="name">Name:</label>
                                <input type="text" placeholder="Enter Name" id="name"
                                    class="form-control @error('name') is-invalid @enderror" name="name"
                                    value="{{ $celebrity_voice->name ?? old('name') }}" />
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="input-style-1 mt-4">
                                <label for="audio">Audio:</label>
                                <input type="file" accept="audio/*" placeholder="Enter Audio" id="audio"
                                    class="form-control @error('audio') is-invalid @enderror" name="audio"
                                    value="{{ old('audio') }}" />
                                @if (!empty($celebrity_voice->audio))
                                    <audio controls class="mt-2">
                                        <source src="{{ asset($celebrity_voice->audio) }}" type="audio/mpeg">
                                    </audio>
                                @endif

                                @error('audio')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="input-style-1 mt-4">
                                <label for="type">Type:</label>

                                <select name="type" id="type"
                                    class="form-control @error('type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="free" @if ($celebrity_voice->type == 'free') selected @endif>Free</option>
                                    <option value="premium" @if ($celebrity_voice->type == 'premium') selected @endif>Premium
                                    </option>
                                </select>
                                @error('type')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="input-style-1 mt-4">
                                <label for="image">Photo:</label>
                                <input type="file" accept="image/*" placeholder="Enter Photo" id="image"
                                    class="form-control dropify @error('image') is-invalid @enderror" name="image"
                                    value="{{ old('image') }}"
                                    data-default-file="{{ asset($celebrity_voice->image ?? 'backend/images/placeholder/image_placeholder.png') }}" />
                                @error('image')
                                    <span class="text-danger" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="{{ route('admin.celebrity_voice.index') }}" class="btn btn-danger me-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
@endpush
