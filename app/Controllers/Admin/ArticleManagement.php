<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;

class ArticleManagement extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $articles = $db->table('articles')
            ->select('articles.*')
            ->orderBy('articles.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Manage Articles | TuneLog',
            'pageHeading' => 'MANAGE ARTICLES.',
            'articles' => $articles,
        ];

        return view('admin/articles/index', $data);
    }
    public function create()
{
    $data = [
        'title' => 'Add Article | TuneLog',
        'pageHeading' => 'ADD NEW ARTICLE.',
    ];

    return view('admin/articles/create', $data);
}

public function store()
{
    // Validate submitted form data
    $rules = [
        'title' => 'required|max_length[255]',
        'category' => 'permit_empty|max_length[255]',
        'excerpt' => 'permit_empty',
        'cover_image' => 'permit_empty|valid_url',
        'content' => 'required',
        'status' => 'required|in_list[draft,published]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    $articleModel = new ArticleModel();

    // Generate URL-friendly slug
    helper('url');

    $baseSlug = url_title(
        $this->request->getPost('title'),
        '-',
        true
    );

    $slug = $baseSlug;
    $counter = 2;

    // Ensure the slug is unique
    while ($articleModel->where('slug', $slug)->first()) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    $status = $this->request->getPost('status');

    // Prepare article data
    $articleData = [
        'admin_id' => session()->get('admin_id'),
        'title' => $this->request->getPost('title'),
        'slug' => $slug,
        'category' => $this->request->getPost('category') ?: null,
        'excerpt' => $this->request->getPost('excerpt') ?: null,
        'cover_image' => $this->request->getPost('cover_image') ?: null,
        'content' => $this->request->getPost('content'),
        'status' => $status,
        'published_at' => $status === 'published'
            ? date('Y-m-d H:i:s')
            : null,
    ];

    // Insert article into database
    if (!$articleModel->insert($articleData)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to create article.');
    }

    return redirect()->to('/admin/articles')
        ->with('success', 'Article created successfully.');
}
public function edit($id)
{
    $articleModel = new ArticleModel();
    $article = $articleModel->find($id);

    if (!$article) {
        return redirect()->to('/admin/articles')
            ->with('error', 'Article not found.');
    }

    $data = [
        'title' => 'Edit Article | TuneLog',
        'pageHeading' => 'EDIT ARTICLE.',
        'article' => $article,
    ];

    return view('admin/articles/edit', $data);

}

public function update($id)
{
    $articleModel = new ArticleModel();
    $article = $articleModel->find($id);

    if (!$article) {
        return redirect()->to('/admin/articles')
            ->with('error', 'Article not found.');
    }

    $rules = [
        'title' => 'required|max_length[255]',
        'category' => 'permit_empty|max_length[255]',
        'excerpt' => 'permit_empty',
        'cover_image' => 'permit_empty|valid_url',
        'content' => 'required',
        'status' => 'required|in_list[draft,published]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
    }

    helper('url');

    $baseSlug = url_title($this->request->getPost('title'), '-', true);
    $slug = $baseSlug;
    $counter = 2;

    while ($articleModel->where('slug', $slug)->where('id !=', $id)->first()) {
        $slug = $baseSlug . '-' . $counter;
        $counter++;
    }

    $status = $this->request->getPost('status');
    $articleData = [
        'title' => $this->request->getPost('title'),
        'slug' => $slug,
        'category' => $this->request->getPost('category') ?: null,
        'excerpt' => $this->request->getPost('excerpt') ?: null,
        'cover_image' => $this->request->getPost('cover_image') ?: null,
        'content' => $this->request->getPost('content'),
        'status' => $status,
        'published_at' => $status === 'published'
            ? ($article['published_at'] ?? date('Y-m-d H:i:s'))
            : null,
    ];

    if (!$articleModel->update($id, $articleData)) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Failed to update article.');
    }

    return redirect()->to('/admin/articles')
        ->with('success', 'Article updated successfully.');
}
    public function delete($id)
    {
        $articleModel = new \App\Models\ArticleModel();

        $article = $articleModel->find($id);

        if (!$article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Article not found.'
            );
        }

        $articleModel->delete($id);

        return redirect()->to('/admin/articles')
            ->with('success', 'Article deleted successfully.');
    }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (!is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No articles were selected.');
        }

        $ids = array_filter(array_map('intval', $ids));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid articles were selected.');
        }

        $articleModel = new \App\Models\ArticleModel();
        $deleted = 0;
        $updated = 0;

        switch ($action) {
            case 'delete':
                foreach ($ids as $id) {
                    if ($articleModel->delete($id)) {
                        $deleted++;
                    }
                }
                break;

            case 'publish':
                $now = date('Y-m-d H:i:s');
                foreach ($ids as $id) {
                    if ($articleModel->update($id, [
                        'status' => 'published',
                        'published_at' => $now,
                    ])) {
                        $updated++;
                    }
                }
                break;

            case 'draft':
                foreach ($ids as $id) {
                    if ($articleModel->update($id, [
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
            return redirect()->to('/admin/articles')
                ->with('success', "$deleted article(s) deleted successfully.");
        }

        return redirect()->to('/admin/articles')
            ->with('success', "$updated article(s) updated successfully.");
    }
}