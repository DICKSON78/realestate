<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'documentable_type' => 'required|string', 'documentable_id' => 'required|integer',
            'name' => 'required|string|max:255', 'file' => 'required|file|max:10240',
            'type' => 'nullable|in:title_deed,survey_plan,contract,receipt,id_document,map,other',
            'notes' => 'nullable|string',
        ]);
        $data['path'] = $request->file('file')->store('documents', 'public');
        $data['uploaded_by'] = auth()->id();
        return response()->json(Document::create($data), 201);
    }

    public function download(Document $document)
    {
        if (!Storage::disk('public')->exists($document->path)) {
            return response()->json(['message' => 'File not found'], 404);
        }
        return Storage::disk('public')->download($document->path, $document->name);
    }

    public function destroy(Document $document): JsonResponse
    {
        Storage::disk('public')->delete($document->path);
        $document->delete();
        return response()->json(['message' => 'Document deleted']);
    }
}
