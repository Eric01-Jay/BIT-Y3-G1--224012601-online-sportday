<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\{Event, Registration};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class RegistrationController
{
    private const WRITERS = ['admin', 'organizer'];

    public function index(): void
    {
        Auth::require();
        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $eid = (int)($_GET['event_id'] ?? 0);
        View::render('registrations/index', [
            'title' => 'Registrations', 'registrations' => Registration::all($q, $status, $eid),
            'events' => Event::options(), 'q' => $q, 'status' => $status, 'event_id' => $eid,
            'success' => Flash::get('success'), 'error' => Flash::get('error'),
        ]);
    }

    /** Any logged-in user may open the form to register; only staff may edit existing rows. */
    public function form(): void
    {
        Auth::require();
        $id = (int)($_GET['id'] ?? 0);
        if ($id) Auth::require(...self::WRITERS);
        $r = $id ? Registration::find($id) : null;
        if ($id && !$r) { http_response_code(404); exit('Registration not found.'); }
        View::render('registrations/form', [
            'title' => $r ? 'Edit registration' : 'Register for a race', 'registration' => $r,
            'events' => Event::options(), 'errors' => Flash::get('errors', []),
            'preselect' => (int)($_GET['event_id'] ?? 0),
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Auth::require();
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/registrations.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        if ($id) Auth::require(...self::WRITERS);
        [$data, $errors] = Validator::registration($_POST);
        if (!Auth::hasRole(...self::WRITERS)) $data['status'] = 'Pending';   // students cannot self-confirm
        if (!$errors && !Event::find($data['event_id'])) $errors['event_id'] = 'That event does not exist.';
        if (!$errors && Registration::duplicate($data['event_id'], $data['student_name'], $data['race_category'], $id))
            $errors['duplicate'] = 'This student is already registered for that race at this event.';
        if ($errors) {
            Flash::set('errors', array_values($errors));
            Flash::keepOld($_POST);
            View::redirect($id ? "/registration-form.php?id={$id}" : '/registration-form.php');
        }
        if ($id) { Registration::update($id, $data); Flash::set('success', 'Registration updated.'); }
        else     { Registration::create($data);      Flash::set('success', 'Registration submitted.'); }
        View::redirect('/registrations.php');
    }

    public function delete(): void
    {
        Auth::require(...self::WRITERS);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/registrations.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) { Registration::delete($id); Flash::set('success', 'Registration deleted.'); }
        View::redirect('/registrations.php');
    }
}
