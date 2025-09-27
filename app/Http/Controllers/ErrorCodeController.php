<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ErrorCode;
use App\Http\Resources\ErrorCodeResource;
use App\Http\Requests\ErrorCodeRequest;

class ErrorCodeController extends Controller
{
    public function index(Request $request)
    {
        $errorCodes = ErrorCode::all();
        return ErrorCodeResource::collection($errorCodes->load('category'));
    }

    public function store(ErrorCodeRequest $request) {
        $errorCode = ErrorCode::create($request->validated());
        return $errorCode;
    }

    public function show(ErrorCode $errorCode)
    {
        return new ErrorCodeResource($errorCode->load('category'));
    }

    public function update(ErrorCodeRequest $request, ErrorCode $errorCode)
    {
        $errorCode->update($request->validated());
        return new ErrorCodeResource($errorCode);
    }
 
    public function destroy($id) {
        $errorCode=ErrorCode::find($id);
        $errorCode->delete();
    }
}