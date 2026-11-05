<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArtistModel;

class ArtistManagement extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $artists = $db->table('artists')
            ->select('
                artists.*,
                COUNT(albums.id) AS album_count
            ')
            ->join('albums', 'albums.artist_id = artists.id', 'left')
            ->groupBy('artists.id')
            ->orderBy('artists.name', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Manage Artists | TuneLog',
            'pageHeading' => 'MANAGE ARTISTS.',
            'artists' => $artists,
        ];

        return view('admin/artists/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Artist | TuneLog',
            'pageHeading' => 'ADD NEW ARTIST.',
        ];

        return view('admin/artists/create', $data);
    }

    public function store()
    {
        $rules = [
            'name'    => 'required|max_length[255]',
            'bio'     => 'permit_empty',
            'website' => 'permit_empty|valid_url',
            'image'   => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif,image/webp]|max_size[image,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $artistModel = new ArtistModel();

        $data = [
            'name'    => $this->request->getPost('name'),
            'bio'     => $this->request->getPost('bio'),
            'website' => $this->request->getPost('website'),
        ];

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/artists';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $newName = $image->getRandomName();
            $image->move($uploadPath, $newName);
            $data['image'] = 'uploads/artists/' . $newName;
        }

        $artistModel->insert($data);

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
            'image'   => 'permit_empty|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/gif,image/webp]|max_size[image,2048]',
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

        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/artists';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }

            $newName = $image->getRandomName();
            $image->move($uploadPath, $newName);
            $data['image'] = 'uploads/artists/' . $newName;

            $oldImage = $artist['image'] ?? null;
            if (!empty($oldImage) && str_starts_with($oldImage, 'uploads/artists/')) {
                $oldPath = FCPATH . $oldImage;
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        $artistModel->update($id, $data);

        return redirect()->to('/admin/artists')
            ->with('success', 'Artist updated successfully.');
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
