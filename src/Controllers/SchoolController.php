<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\School;
use App\Services\Validator;
use App\Support\{Auth, Csrf, Flash, View};

final class SchoolController
{
    private const WRITERS = ['admin', 'organizer'];

    public function index(): void
    {
        Auth::require();
        $q = trim((string)($_GET['q'] ?? ''));
        View::render('schools/index', [
            'title' => 'Schools', 'schools' => School::all($q), 'q' => $q,
            'success' => Flash::get('success'), 'error' => Flash::get('error'),
        ]);
    }

    public function show(): void
    {
        Auth::require();
        $s = School::find((int)($_GET['id'] ?? 0));
        if (!$s) { http_response_code(404); exit('School not found.'); }
        View::render('schools/show', [
            'title' => $s['name'], 'school' => $s,
            'events' => \App\Models\Event::all('', (int)$s['school_id']),
        ]);
    }

    public function form(): void
    {
        Auth::require(...self::WRITERS);
        $id = (int)($_GET['id'] ?? 0);
        $s = $id ? School::find($id) : null;
        if ($id && !$s) { http_response_code(404); exit('School not found.'); }
        View::render('schools/form', [
            'title' => $s ? 'Edit school' : 'New school', 'school' => $s,
            'errors' => Flash::get('errors', []),
        ]);
        Flash::clearOld();
    }

    public function save(): void
    {
        Auth::require(...self::WRITERS);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/schools.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        [$data, $errors] = Validator::school($_POST);
        if (!$errors && School::nameTaken($data['name'], $id)) $errors['name'] = 'A school with this name already exists.';
        if ($errors) {
            Flash::set('errors', array_values($errors));
            Flash::keepOld($_POST);
            View::redirect($id ? "/school-form.php?id={$id}" : '/school-form.php');
        }
        if ($id) { School::update($id, $data); Flash::set('success', 'School updated.'); }
        else     { School::create($data);      Flash::set('success', 'School created.'); }
        View::redirect('/schools.php');
    }

    public function delete(): void
    {
        Auth::require(...self::WRITERS);
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') View::redirect('/schools.php');
        Csrf::require();
        $id = (int)($_POST['id'] ?? 0);
        try {
            if ($id > 0) { School::delete($id); Flash::set('success', 'School deleted.'); }
        } catch (\PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;     // FK RESTRICT: school still has events
            Flash::set('error', 'Cannot delete a school that still has events. Delete or move its events first.');
        }
        View::redirect('/schools.php');
    }
}
