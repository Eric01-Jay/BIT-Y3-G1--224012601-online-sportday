<?php
declare(strict_types=1);
namespace App\Controllers\Api;

use App\Models\Event;
use App\Support\{Auth, Response};

final class EventApiController
{
    public function index(): void
    {
        Auth::requireApi();
        $rows = Event::all(trim((string)($_GET['q'] ?? '')), (int)($_GET['school_id'] ?? 0));
        Response::json(['ok' => true, 'data' => ['events' => $rows]]);
    }
}
