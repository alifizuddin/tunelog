<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ReviewModel;

class ReviewManagement extends BaseController
{
    public function index()
    {
        $reviewModel = new ReviewModel();
        $search      = trim((string) $this->request->getGet('q'));
        $status      = trim((string) $this->request->getGet('status'));
        $perPage     = 15;

        $reviewModel
            ->select('
                reviews.*,
                albums.title AS album_title,
                albums.slug AS album_slug,
                artists.name AS artist_name
            ')
            ->join('albums', 'albums.id = reviews.album_id')
            ->join('artists', 'artists.id = albums.artist_id')
            ->orderBy('reviews.created_at', 'DESC');

        if ($search !== '') {
            $reviewModel->groupStart()
                ->like('albums.title', $search)
                ->orLike('artists.name', $search)
                ->orLike('reviews.headline', $search)
                ->groupEnd();
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $reviewModel->where('reviews.status', $status);
        }

        $data = [
            'title'       => 'Manage Reviews | TuneLog',
            'pageHeading' => 'MANAGE REVIEWS.',
            'reviews'     => $reviewModel->paginate($perPage, 'default'),
            'pager'       => $reviewModel->pager,
            'search'      => $search,
            'status'      => $status,
            'total'       => $reviewModel->pager ? $reviewModel->pager->getTotal('default') : 0,
        ];

        return view('admin/reviews/index', $data);
    }
    public function create()
{
    $db = \Config\Database::connect();

    // Retrieve albums that do not already have a review
    $albums = $db->table('albums')
        ->select('albums.id, albums.title, artists.name AS artist_name')
        ->join('artists', 'artists.id = albums.artist_id')
        ->whereNotIn(
            'albums.id',
            function ($builder) {
                $builder->select('album_id')->from('reviews');
            }
        )
        ->orderBy('albums.title', 'ASC')
        ->get()
        ->getResultArray();

    $data = [
        'title' => 'Add Review | TuneLog',
        'pageHeading' => 'ADD NEW REVIEW.',
        'albums' => $albums,
    ];

    return view('admin/reviews/create', $data);
}
public function store()
{
    $rules = [
        'album_id' => 'required|is_natural_no_zero|is_not_unique[albums.id]',
        'rating' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[10]',
        'headline' => 'permit_empty|max_length[255]',
        'content' => 'required',
        'status' => 'required|in_list[draft,published]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $albumId = (int) $this->request->getPost('album_id');

    $reviewModel = new \App\Models\ReviewModel();

    // Prevent multiple reviews for the same album
    if ($reviewModel->where('album_id', $albumId)->first()) {
        return redirect()->back()
            ->withInput()
            ->with('errors', [
                'album_id' => 'This album already has a review.'
            ]);
    }

    $status = $this->request->getPost('status');
    $content = rich_text_sanitize((string) $this->request->getPost('content'));

    if (! rich_text_has_content($content)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['content' => 'Review content is required.']);
    }

    $reviewData = [
        'album_id' => $albumId,
        'admin_id' => session()->get('admin_id'),
        'rating' => $this->request->getPost('rating'),
        'headline' => trim($this->request->getPost('headline')) ?: null,
        'content' => $content,
        'status' => $status,
        'published_at' => $status === 'published'
            ? date('Y-m-d H:i:s')
            : null,
    ];

    if (!$reviewModel->insert($reviewData)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', [
                'database' => 'Unable to create the review.'
            ]);
    }

    return redirect()->to('/admin/reviews')
        ->with('success', 'Review successfully created!');
}
public function edit($id)
{
    $reviewModel = new \App\Models\ReviewModel();

    // Find the review
    $review = $reviewModel->find($id);

    if (!$review) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Review not found.'
        );
    }

    $db = \Config\Database::connect();

    // Retrieve the associated album and artist
    $album = $db->table('albums')
        ->select('albums.id, albums.title, artists.name AS artist_name')
        ->join('artists', 'artists.id = albums.artist_id')
        ->where('albums.id', $review['album_id'])
        ->get()
        ->getRowArray();

    $data = [
        'title' => 'Edit Review | TuneLog',
        'pageHeading' => 'EDIT REVIEW.',
        'review' => $review,
        'album' => $album,
    ];

    return view('admin/reviews/edit', $data);
}
public function update($id)
{
    $reviewModel = new \App\Models\ReviewModel();

    // Find the review
    $review = $reviewModel->find($id);

    if (!$review) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
            'Review not found.'
        );
    }

    $rules = [
        'rating' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[10]',
        'headline' => 'permit_empty|max_length[255]',
        'content' => 'required',
        'status' => 'required|in_list[draft,published]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $status = $this->request->getPost('status');
    $content = rich_text_sanitize((string) $this->request->getPost('content'));

    if (! rich_text_has_content($content)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', ['content' => 'Review content is required.']);
    }

    $reviewData = [
        'rating' => $this->request->getPost('rating'),
        'headline' => trim($this->request->getPost('headline')) ?: null,
        'content' => $content,
        'status' => $status,
        'published_at' => $status === 'published'
            ? ($review['published_at'] ?? date('Y-m-d H:i:s'))
            : null,
    ];

    if (!$reviewModel->update($id, $reviewData)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', [
                'database' => 'Unable to update the review.'
            ]);
    }

    return redirect()->to('/admin/reviews')
        ->with('success', 'Review successfully updated!');
}
    public function delete($id)
    {
        $reviewModel = new \App\Models\ReviewModel();

        // Find the review
        $review = $reviewModel->find($id);

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Review not found.'
            );
        }

        if (!$reviewModel->delete($id)) {
            return redirect()->back()
                ->with('error', 'Unable to delete the review.');
        }

        return redirect()->to('/admin/reviews')
            ->with('success', 'Review successfully deleted!');
    }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (!is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No reviews were selected.');
        }

        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid reviews were selected.');
        }

        $reviewModel = new \App\Models\ReviewModel();
        $db = \Config\Database::connect();
        $deleted = 0;
        $updated = 0;

        switch ($action) {
            case 'delete':
                $db->transBegin();
                foreach ($ids as $id) {
                    if ($reviewModel->delete($id)) {
                        $deleted++;
                    }
                }
                if (!$db->transStatus()) {
                    $db->transRollback();
                    return redirect()->back()
                        ->with('error', 'Failed to delete the selected reviews.');
                }
                $db->transCommit();
                break;

            case 'publish':
                $now = date('Y-m-d H:i:s');
                foreach ($ids as $id) {
                    if ($reviewModel->update($id, [
                        'status' => 'published',
                        'published_at' => $now,
                    ])) {
                        $updated++;
                    }
                }
                break;

            case 'draft':
                foreach ($ids as $id) {
                    if ($reviewModel->update($id, [
                        'status' => 'draft',
                        'published_at' => null,
                    ])) {
                        $updated++;
                    }
                }
                break;

            default:
                return redirect()->back()
                    ->with('error', 'Invalid bulk action.');
        }

        if ($action === 'delete') {
            return redirect()->to('/admin/reviews')
                ->with('success', "$deleted review(s) deleted successfully.");
        }

        return redirect()->to('/admin/reviews')
            ->with('success', "$updated review(s) updated successfully.");
    }

}