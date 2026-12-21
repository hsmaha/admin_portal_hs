<?php

namespace App\Http\Controllers\Admin;

use App\Asset;
use App\AssetDocument;
use App\Http\Controllers\Controller;
use App\Http\Requests\UploadAssetDocumentRequest;
use App\Http\Resources\AssetDocumentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetDocumentController extends Controller
{
    public function index(Request $request, Asset $asset)
    {
        if (! $request->user()->can('asset_view')) {
            abort(403);
        }

        return AssetDocumentResource::collection($asset->documents()->with('uploadedBy')->latest()->get());
    }

    public function store(UploadAssetDocumentRequest $request, Asset $asset)
    {
        if (! $request->user()->can('asset.documents')) {
            abort(403);
        }

        $file = $request->file('file');
        $fileName = time().'_'.$file->getClientOriginalName();
        Storage::disk('public')->put('assets/documents/'.$fileName, file_get_contents($file));

        $document = AssetDocument::create([
            'asset_id' => $asset->id,
            'assignment_id' => $request->assignment_id,
            'document_type' => $request->document_type,
            'file_path' => 'assets/documents/'.$fileName,
            'original_filename' => $file->getClientOriginalName(),
            'uploaded_by' => $request->user()->id,
            'remarks' => $request->remarks,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Document uploaded successfully.',
            'data' => new AssetDocumentResource($document),
        ]);
    }

    public function destroy(Request $request, AssetDocument $assetDocument)
    {
        if (! $request->user()->can('asset.documents')) {
            abort(403);
        }

        Storage::disk('public')->delete($assetDocument->file_path);
        $assetDocument->delete();

        return response()->json(['status' => true, 'message' => 'Document deleted successfully.']);
    }
}
