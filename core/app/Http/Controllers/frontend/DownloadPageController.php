<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\Download;
use App\Models\DownloadCategory;
use Illuminate\Http\Request;

class DownloadPageController extends Controller
{

 public function downloads()
{
    $categories = DownloadCategory::orderBy('name')->get();

    $downloads = Download::with('category')
        ->orderBy('upload_date', 'desc')
        ->get()
        ->groupBy(fn ($item) => $item->category->name ?? 'Others');

    return view('frontend.modules.downloads.downloads',
        compact('categories', 'downloads'));
}


public function downloadsByCategory(Request $request)
{
    $query = Download::with('category')
        ->orderBy('upload_date', 'desc');

    if ($request->category_id) {
        $query->where('download_category_id', $request->category_id);
    }

    $downloads = $query->get()
        ->groupBy(fn ($item) => $item->category->name ?? 'Others');

    if ($downloads->isEmpty()) {
        return '<div class="alert alert-info">No downloads found.</div>';
    }

    $html = '';

    foreach ($downloads as $category => $items) {
        $html .= '
        <div class="card shadow-sm border-0 section-card mb-4">
            <div class="card-header bg-primary-teal py-3">
                <h2 class="h5 mb-0 text-white">
                    <i class="bi bi-mortarboard me-2"></i>'.$category.'
                </h2>
            </div>
            <ul class="list-group list-group-flush form-list">';

        foreach ($items as $item) {
            $html .= '
            <li class="list-group-item d-flex justify-content-between align-items-center form-item">
                '.$item->title.'
                <a href="'.asset($item->file_path).'"
                   class="btn btn-sm btn-outline-dark-accent download-btn"
                   target="_blank">
                    <i class="ri-download-cloud-line"></i> PDF
                </a>
            </li>';
        }

        $html .= '</ul></div>';
    }

    return response($html);
}

}
