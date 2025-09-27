<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\LocaleResource;
use Illuminate\Http\Request;
use App\Models\Locale;

class LocalesController extends Controller
{
    public function index(Request $request)
    {
        app()->setLocale($request->has('language') ? $request->input('language') : 'en');
        $locales = Locale::all();

        return LocaleResource::collection($locales);
    }

    public function show(Request $request, $id)
    {
        app()->setLocale($request->has('language') ? $request->input('language') : 'en');
        return new LocaleResource(Locale::find($id));
    }

    public function store(Request $request)
    {
        $locale = Locale::create($request->all())
            ->setLocale($request->has('language') ? $request->input('language') : 'en');
        return new LocaleResource($locale);
    }

    public function update(Request $request, Locale $locale)
    {
        $locale->setLocale($request->has('language') ? $request->input('language') : 'en')
            ->update($request->all());
        return new LocaleResource($locale);
    }

    public function destroy($ids)
    {
        $ids = explode(',', $ids);
        return Locale::whereIn('id', $ids)->delete();
    }

    public function search(Request $request)
    {
        $locales = Locale::where('key', $request->keywords)->get();
        return response()->json($locales);
    }
}
