<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtistModel;

class ArtistManagement extends BaseController
{
    public function index()
    {
        $artistModel = new ArtistModel();
        $search      = trim((string) $this->request->getGet('q'));
        $perPage     = 15;

        $artistModel
            ->select('
                artists.*,
                COUNT(albums.id) AS album_count
            ')
            ->join('albums', 'albums.artist_id = artists.id', 'left')
            ->groupBy('artists.id')
            ->orderBy('artists.name', 'ASC');

        if ($search !== '') {
            $artistModel->like('artists.name', $search);
        }

        $data = [
            'title'       => 'Manage Artists | TuneLog',
            'pageHeading' => 'MANAGE ARTISTS.',
            'artists'     => $artistModel->paginate($perPage, 'default'),
            'pager'       => $artistModel->pager,
            'search'      => $search,
            'total'       => $artistModel->pager ? $artistModel->pager->getTotal('default') : 0,
        ];

        return view('admin/artists/index', $data);
    }

    public function create()
    {
        $name = trim((string) $this->request->getGet('name'));
        $from = $this->request->getGet('from');

        $data = [
            'title' => 'Add Artist | TuneLog',
            'pageHeading' => 'ADD NEW ARTIST.',
            'prefillName' => $name,
            'fromAlbum' => $from === 'album',
        ];

        return view('admin/artists/create', $data);
    }

    public function options()
    {
        $artistModel = new ArtistModel();
        $artists = $artistModel
            ->select('id, name')
            ->orderBy('name', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'success' => true,
            'artists' => $artists,
        ]);
    }

    public function store()
    {
        $rules = [
            'name'    => 'required|max_length[255]',
            'bio'     => 'permit_empty',
            'website' => 'permit_empty|valid_url',
            'image'   => 'permit_empty|valid_url',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $artistModel = new ArtistModel();
        $name = trim((string) $this->request->getPost('name'));

        $data = [
            'name'    => $name,
            'slug'    => $this->uniqueSlug($name),
            'bio'     => $this->request->getPost('bio'),
            'website' => $this->request->getPost('website'),
            'image'   => $this->request->getPost('image') ?: null,
        ];

        $artistId = $artistModel->insert($data);

        if ($artistId === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['artist' => 'Unable to save the artist. Please try again.']);
        }

        if ($this->request->getPost('from') === 'album') {
            return view('admin/artists/created_for_album', [
                'title' => 'Artist Added | TuneLog',
                'artist' => [
                    'id' => $artistId,
                    'name' => $data['name'],
                ],
            ]);
        }

        return redirect()->to('/admin/artists')
            ->with('success', 'Artist added successfully.');
    }

    public function edit($id)
    {
        $artistModel = new ArtistModel();
        $artist = $artistModel->find($id);

        if (!$artist) {
            return redirect()->to('/admin/artists')
                ->with('error', 'Artist not found.');
        }

        $data = [
            'title'       => 'Edit Artist | TuneLog',
            'pageHeading' => 'EDIT ARTIST.',
            'artist'      => $artist,
        ];

        return view('admin/artists/edit', $data);
    }

    public function update($id)
    {
        $artistModel = new ArtistModel();
        $artist = $artistModel->find($id);

        if (!$artist) {
            return redirect()->to('/admin/artists')
                ->with('error', 'Artist not found.');
        }

        $rules = [
            'name'    => 'required|max_length[255]',
            'bio'     => 'permit_empty',
            'website' => 'permit_empty|valid_url',
            'image'   => 'permit_empty|valid_url',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'    => $this->request->getPost('name'),
            'bio'     => $this->request->getPost('bio'),
            'website' => $this->request->getPost('website'),
        ];

        $imageUrl = trim((string) $this->request->getPost('image'));
        if ($imageUrl !== '') {
            $data['image'] = $imageUrl;
        }

        $artistModel->update($id, $data);

        return redirect()->to('/admin/artists')
            ->with('success', 'Artist deleted successfully.');
    }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (!is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No artists were selected.');
        }

        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid artists were selected.');
        }

        if ($action !== 'delete') {
            return redirect()->back()
                ->with('error', 'Invalid bulk action.');
        }

        $db = \Config\Database::connect();
        $artistModel = new ArtistModel();

        $deleted = 0;
        $skipped = 0;

        $db->transBegin();

        foreach ($ids as $id) {
            $hasAlbums = $db->table('albums')
                ->where('artist_id', $id)
                ->countAllResults() > 0;

            if ($hasAlbums) {
                $skipped++;
                continue;
            }

            if ($artistModel->delete($id)) {
                $deleted++;
            } else {
                $skipped++;
            }
        }

        if (!$db->transStatus()) {
            $db->transRollback();

            return redirect()->back()
                ->with('error', 'Failed to delete the selected artists.');
        }

        $db->transCommit();

        $message = "$deleted artist(s) deleted successfully.";
        if ($skipped > 0) {
            $message .= " $skipped skipped (have one or more albums or could not be deleted).";
        }

        return redirect()->to('/admin/artists')
            ->with('success', $message);
    }

    private function uniqueSlug(string $name): string
    {
        helper('url');

        $baseSlug = url_title($name, '-', true);
        if ($baseSlug === '') {
            $baseSlug = 'artist';
        }

        $baseSlug = substr($baseSlug, 0, 240);
        $slug = $baseSlug;
        $suffix = 2;
        $artists = \Config\Database::connect()->table('artists');

        while ($artists->where('slug', $slug)->countAllResults() > 0) {
            $slug = $baseSlug . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    public function delete($id)
    {
        $artistModel = new ArtistModel();
        $artist = $artistModel->find($id);

        if (!$artist) {
            return redirect()->to('/admin/artists')
                ->with('error', 'Artist not found.');
        }

        $artistModel->delete($id);

        return redirect()->to('/admin/artists')
            ->with('success', 'Artist deleted successfully.');
    }
}
