<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GenreModel;

class GenreManagement extends BaseController
{
    public function index()
    {
        $genreModel = new GenreModel();
        $search     = trim((string) $this->request->getGet('q'));
        $perPage    = 15;

        $genreModel
            ->select('
                genres.*,
                COUNT(album_genres.album_id) AS album_count
            ')
            ->join('album_genres', 'album_genres.genre_id = genres.id', 'left')
            ->groupBy('genres.id')
            ->orderBy('genres.name', 'ASC');

        if ($search !== '') {
            $genreModel->groupStart()
                ->like('genres.name', $search)
                ->orLike('genres.slug', $search)
                ->groupEnd();
        }

        $data = [
            'title'       => 'Manage Genres | TuneLog',
            'pageHeading' => 'MANAGE GENRES.',
            'genres'      => $genreModel->paginate($perPage, 'default'),
            'pager'       => $genreModel->pager,
            'search'      => $search,
            'total'       => $genreModel->pager ? $genreModel->pager->getTotal('default') : 0,
        ];

        return view('admin/genres/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Genre | TuneLog',
            'pageHeading' => 'ADD NEW GENRE.',
        ];

        return view('admin/genres/create', $data);
    }

    public function store()
    {
        helper('url');

        $rules = [
            'name' => 'required|max_length[255]',
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $slug = url_title($name, '-', true);

        $genreModel = new GenreModel();

        if ($genreModel->where('slug', $slug)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['name' => 'This genre already exists.']);
        }

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ];

        $genreModel->insert($data);

        return redirect()->to('/admin/genres')
            ->with('success', 'Genre added successfully.');
    }

    public function edit($id)
    {
        $genreModel = new GenreModel();
        $genre = $genreModel->find($id);

        if (!$genre) {
            return redirect()->to('/admin/genres')
                ->with('error', 'Genre not found.');
        }

        $data = [
            'title' => 'Edit Genre | TuneLog',
            'pageHeading' => 'EDIT GENRE.',
            'genre' => $genre,
        ];

        return view('admin/genres/edit', $data);
    }

    public function update($id)
    {
        helper('url');

        $genreModel = new GenreModel();
        $genre = $genreModel->find($id);

        if (!$genre) {
            return redirect()->to('/admin/genres')
                ->with('error', 'Genre not found.');
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'description' => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));
        $slug = url_title($name, '-', true);

        $existing = $genreModel->where('slug', $slug)->where('id !=', $id)->first();
        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['name' => 'This genre already exists.']);
        }

        $data = [
            'name' => $name,
            'slug' => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
        ];

        $genreModel->update($id, $data);

        return redirect()->to('/admin/genres')
            ->with('success', 'Genre updated successfully.');
    }

    public function delete($id)
    {
        $genreModel = new GenreModel();
        $genre = $genreModel->find($id);

        if (!$genre) {
            return redirect()->to('/admin/genres')
                ->with('error', 'Genre not found.');
        }

        $db = \Config\Database::connect();

        $inUse = $db->table('album_genres')
            ->where('genre_id', $id)
            ->countAllResults() > 0;

        if ($inUse) {
            return redirect()->to('/admin/genres')
                ->with('error', 'This genre cannot be deleted because it is assigned to one or more albums.');
        }

        $genreModel->delete($id);

        return redirect()->to('/admin/genres')
            ->with('success', 'Genre deleted successfully.');
    }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (!is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No genres were selected.');
        }

        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid genres were selected.');
        }

        if ($action !== 'delete') {
            return redirect()->back()
                ->with('error', 'Invalid bulk action.');
        }

        $db = \Config\Database::connect();
        $genreModel = new GenreModel();

        $deleted = 0;
        $skipped = 0;

        $db->transBegin();

        foreach ($ids as $id) {
            $inUse = $db->table('album_genres')
                ->where('genre_id', $id)
                ->countAllResults() > 0;

            if ($inUse) {
                $skipped++;
                continue;
            }

            if ($genreModel->delete($id)) {
                $deleted++;
            } else {
                $skipped++;
            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Failed to delete the selected genres.');
        }

        $db->transCommit();

        $message = "$deleted genre(s) deleted successfully.";
        if ($skipped > 0) {
            $message .= " $skipped skipped (assigned to one or more albums or could not be deleted).";
        }

        return redirect()->to('/admin/genres')
            ->with('success', $message);
    }
}
