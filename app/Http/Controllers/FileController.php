<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Uploadtable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FileController extends Controller
{
    public function store(Request $request)
    {
        $this->validateRequest($request);

        [$filePath, $fileType, $imageUid] = $this->handleFileUpload($request);

        $upload = Uploadtable::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'file_type' => $fileType,
            'image_uid' => $imageUid
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->formatDocument($upload)
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->validateRequest($request);

        $document = Uploadtable::find($id);
        if (!$document) {
            return response()->json(['success' => false], 404);
        }

        if ($request->hasFile('file')) {
            $this->deleteFile($document);
            [$document->file_path, $document->file_type, $document->image_uid] =
                $this->handleFileUpload($request);
        }

        $document->title = $request->title;
        $document->description = $request->description;
        $document->save(); // 🔥 IMPORTANT FIX

        return response()->json([
            'success' => true,
            'data' => $this->formatDocument($document)
        ]);
    }

    public function destroy($id)
    {
        $document = Uploadtable::find($id);
        if (!$document) {
            return response()->json(['success' => false], 404);
        }

        $this->deleteFile($document);
        $document->delete();

        return response()->json(['success' => true]);
    }

    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Uploadtable::latest()->get()
        ]);
    }

    private function validateRequest(Request $request): void
    {
        Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,csv,xls,xlsx'
        ])->validate();
    }

    private function handleFileUpload(Request $request): array
    {
        if (!$request->hasFile('file')) {
            return [null, null, null];
        }

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());

        $isImage = in_array($ext, ['jpg', 'jpeg', 'png']);
        $useCloud = $request->boolean('save_to_cloud');

        if ($isImage && $useCloud) {
            $uid = (string) Str::uuid();
            return [
                $file->storeAs('images', "$uid.$ext", 'cloud'),
                $ext,
                $uid
            ];
        }

        return [
            $file->store('documents', 'public'),
            $ext,
            null
        ];
    }

    private function deleteFile(Uploadtable $document): void
    {
        if (!$document->file_path) {
            return;
        }

        $disk = $document->image_uid ? 'cloud' : 'public';

        if (Storage::disk($disk)->exists($document->file_path)) {
            Storage::disk($disk)->delete($document->file_path);
        }
    }

    private function formatDocument($document): array
    {
        return [
            'id' => $document->id,
            'title' => $document->title,
            'description' => $document->description,
            'file_path' => $document->file_path,
            'file_type' => $document->file_type,
            'storage' => $document->image_uid ? 'Cloud' : 'Local',
            'formatted_date' => $document->created_at->format('d/m/Y H:i:s')
        ];
    }

    public function download($id)
    {
        $document = Uploadtable::findOrFail($id);

        if (!$document->file_path) {
            abort(404);
        }

        $disk = $document->image_uid ? 'cloud' : 'public';

        if (!Storage::disk($disk)->exists($document->file_path)) {
            abort(404);
        }

        return Storage::disk($disk)->download($document->file_path);
    }

}
