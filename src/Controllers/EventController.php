<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\{Event, Registration, School};
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class EventController
{
    private const WRITERS = ['admin', 'organizer'];

    public function index(): void
    {
        Auth::require();
        $q = trim((string)($_GET['q'] ?? ''));
        $sid = (int)($_GET['school_id'] ?? 0);
        View::render('events/index', [
            'title' => 'Events', 'events' => Event::all($q, $sid), 'schools' => School::options(),
            'q' => $q, 'school_id' => $sid,
            'success' => Flash::get('success'), 'error' => Flash::get('error'),
        ]);
    }

    public function show(): void
    {
        Auth::require();
        $e = Event::find((int)($_GET['id'] ?? 0));
        if (!$e) { http_response_code(404); exit('Event not found.'); }
        View::render('events/show', [
            'title' => $e['title'], 'event' => $e, 'registrations' => Registration::forEvent((int)$e['event_id']),
            'success' => Flash::get('success'),
        ]);
    }

    public function form(): void
    {
        Auth::require(...self::WRITERS);
        $id = (int)($_GET['id'] ?? 0);
        $e = $id ? Event::find($id) : null;
        if ($id && !$e) { http_response_code(404); exit('Event not found.'); }
        View::render('events/form', [
            'title' => $e ? 'Edit event' : 'New event', 'event' => $e,
            'schools' => School::options(), 'errors' => Flash::get('errors', []),
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Auth::require(...self::WRITERS);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/events.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        [$data, $errors] = Validator::event($_POST);
        if (!$errors && !School::find($data['school_id'])) $errors['school_id'] = 'That school does not exist.';
        if ($errors) {
            Flash::set('errors', array_values($errors));
            Flash::keepOld($_POST);
            View::redirect($id ? "/event-form.php?id={$id}" : '/event-form.php');
        }
        if ($id) { Event::update($id, $data); Flash::set('success', 'Event updated.'); }
        else     { Event::create($data);      Flash::set('success', 'Event created.'); }
        View::redirect('/events.php');
    }

    public function delete(): void
    {
        Auth::require(...self::WRITERS);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/events.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) { Event::delete($id); Flash::set('success', 'Event deleted (its registrations were removed too).'); }
        View::redirect('/events.php');
    }
}
