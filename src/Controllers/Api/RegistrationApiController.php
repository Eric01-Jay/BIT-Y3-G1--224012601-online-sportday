<?php
declare(strict_types=1);
namespace App\Controllers\Api;

use App\Models\{Event, Registration};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Response};

final class RegistrationApiController
{
    private function mutationGuard(string ...$roles): array
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') Response::json(['ok' => false, 'error' => 'POST only'], 405);
        Auth::requireApi(...$roles);
        if (!Csrf::check($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null)) Response::json(['ok' => false, 'error' => 'Invalid CSRF token'], 419);
        return Response::input();
    }

    /** Live search: GET /api/registrations?q=&status=&event_id= */
    public function index(): void
    {
        Auth::requireApi();
        $rows = Registration::all(
            trim((string)($_GET['q'] ?? '')),
            trim((string)($_GET['status'] ?? '')),
            (int)($_GET['event_id'] ?? 0)
        );
        Response::json(['ok' => true, 'data' => ['registrations' => $rows, 'can_manage' => Auth::hasRole('admin', 'organizer')]]);
    }

    public function create(): void
    {
        $in = $this->mutationGuard();
        [$d, $errors] = Validator::registration($in);
        if (!Auth::hasRole('admin', 'organizer')) $d['status'] = 'Pending';
        if (!$errors && !Event::find($d['event_id'])) $errors['event_id'] = 'That event does not exist.';
        if (!$errors && Registration::duplicate($d['event_id'], $d['student_name'], $d['race_category']))
            $errors['duplicate'] = 'This student is already registered for that race at this event.';
        if ($errors) Response::json(['ok' => false, 'errors' => $errors], 422);
        Response::json(['ok' => true, 'data' => ['id' => Registration::create($d)]], 201);
    }

    public function status(): void
    {
        $in = $this->mutationGuard('admin', 'organizer');
        $id = (int)($in['id'] ?? 0);
        $status = (string)($in['status'] ?? '');
        if ($id <= 0 || !in_array($status, Validator::STATUSES, true)) Response::json(['ok' => false, 'error' => 'Invalid id or status'], 422);
        $r = Registration::find($id);
        if (!$r) Response::json(['ok' => false, 'error' => 'Not found'], 404);
        Registration::update($id, ['event_id' => $r['event_id'], 'student_name' => $r['student_name'],
            'class_name' => $r['class_name'], 'race_category' => $r['race_category'], 'status' => $status]);
        Response::json(['ok' => true, 'data' => ['id' => $id, 'status' => $status]]);
    }

    public function delete(): void
    {
        $in = $this->mutationGuard('admin', 'organizer');
        $id = (int)($in['id'] ?? 0);
        if ($id <= 0) Response::json(['ok' => false, 'error' => 'Invalid id'], 422);
        Registration::delete($id);
        Response::json(['ok' => true, 'data' => ['id' => $id]]);
    }
}
