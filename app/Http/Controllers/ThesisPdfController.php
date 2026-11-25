<?php

namespace App\Http\Controllers;

use App\Models\Thesis;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ThesisPdfController extends Controller
{
    /**
     * Stream a thesis PDF from the private disk to an authorized user.
     */
    public function __invoke(Thesis $thesis): StreamedResponse
    {
        Gate::authorize('viewPdf', $thesis);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($thesis->file_path), 404);

        return $disk->response(
            $thesis->file_path,
            Str::slug(Str::limit($thesis->title, 80, '')).'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}
