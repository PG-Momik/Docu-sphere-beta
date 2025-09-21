# PHP Style Guide (Laravel)

All PHP code must adhere to the [PSR-12](https://www.php-fig.org/psr/psr-12/) extended coding style guide.

## Key Principles

1. **Clarity over Brevity:** Code should be easy to read and understand.
2. **Strict Types:** Use `declare(strict_types=1);` in all new files.
3. **Single Responsibility:** Each class and method should have one, well-defined purpose.

### Example: Controller Method

All controller methods should use route-model binding and strong type-hinting where possible.

```php
<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    public function show(Document $document): Response
    {
        if ($document->is_folder) {
            return Inertia::render('Documents/Index', [
                'folder' => $document,
                'documents' => $document->children,
            ]);
        }

        return Inertia::render('Documents/Show', [
            'document' => $document,
        ]);
    }
}
```