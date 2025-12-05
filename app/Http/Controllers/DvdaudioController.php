<?php

namespace App\Http\Controllers;

use App\Models\DvdAudio;
use App\Http\Resources\DvdaudioResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdaudioController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvdaudio
     */
    public function index()
    {
        // ambil semua data dvdaudio
        // $dvdaudios = ....
        $dvdaudios = Dvdaudios::all();

        // return koleksi dvdaudio
        // return ....
        return dvdaudioResource::collection($dvdaudios);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvdaudio baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'year' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
                // 'errors' => ....
            ], 422);
        }

        // Buat data dvdaudio
        // $dvdaudio = ....
        $dvdaudio = Dvdaudio::create($validator->validated());


        // return dvdaudio yang dibuat sebagai resource
        // return ....
        return (new DvdaudioResource($dvdaudio))
        ->additional(['message' => 'Dvdaudio Created Successfully'])
        ->response()
        ->setStatusCode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvdaudio berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvdaudio berdasarkan ID
        // $dvdaudio = ....
        $dvdaudio = Dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json([
                'success' => false,
                'message' => 'Dvdaudio Not Found'
            ], 404);
        }

        // return dvdaudio sebagai resource
        // return ....
        return new DvdaudioResource($dvdaudio);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvdaudio yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'artist' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:0'
        ]);

        // Cari data dvdaudio berdasarkan ID
        $dvdaudio = Dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json([
                'success' => false,
                'message' => 'Dvdaudio Not found'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => 'Please Check Your Request'
            ], 422);
        }

        // Update data dvdaudio
        $dvdaudio->update($validator->validated());

        // return dvdaudio yang diupdate sebagai resource
        return (new DvdaudioResource($dvdaudio))
        ->additional(['message' => 'Dvdaudio Updated Successfully'])
        ->response()
        ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvdaudio
     */
    public function destroy(string $id)
    {
        // Cari data dvdaudio berdasarkan ID
        $dvdaudio = Dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json([
                'success' => false,
                'message' => 'Dvdaudio Not Found'
            ], 404);
        }

        // Hapus data dvdaudio
        $dvdaudio->delete();


        // return message sukses
        return response()->json(['message'=>'Dvdaudio Deleted Successfully'], 200);
    }
}
