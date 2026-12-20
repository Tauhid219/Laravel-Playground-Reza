<?php

namespace Modules\Blade\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

/**
 * Concept: passing data from a controller to Blade views.
 */
class BladeDemoController extends Controller
{
    public function index(): View
    {
        // 📘 CONCEPT: View data — each array key becomes a variable in the view ($fruits, ...).
        return view('blade::index', [
            'fruits' => ['Mango', 'Jackfruit', 'Lychee', 'Guava'],
            'emptyList' => [],
            'status' => 'shipped',
            'price' => 1250.5,
            'untrustedHtml' => '<strong>bold</strong> <script>alert("xss")</script>',
            'selectedFruit' => 'Lychee',
            'snippets' => $this->snippets(),
        ]);
    }

    public function classic(): View
    {
        return view('blade::classic', [
            'renderedAt' => now()->format('H:i:s'),
        ]);
    }

    /**
     * The source code shown under each demo, keyed by file name.
     *
     * @return array<string, string>
     */
    private function snippets(): array
    {
        return collect(File::files(dirname(__DIR__, 2).'/Resources/snippets'))
            ->mapWithKeys(fn (\SplFileInfo $file): array => [$file->getBasename('.txt') => trim(File::get($file->getPathname()))])
            ->all();
    }
}
