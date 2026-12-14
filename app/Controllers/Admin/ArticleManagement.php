<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleManagement extends BaseController
{
    public function index()
    {
        $articleModel = new ArticleModel();
        $search       = trim((string) $this->request->getGet('q'));
        $status       = trim((string) $this->request->getGet('status'));
        $perPage      = 15;

        $builder = $articleModel
            ->select('id, title, category, status, published_at, created_at')
            ->orderBy('created_at', 'DESC');

        if ($search !== '') {
            $builder->groupStart()
                ->like('title', $search)
                ->orLike('category', $search)
                ->groupEnd();
        }

        if (in_array($status, ['draft', 'published'], true)) {
            $builder->where('status', $status);
        }

        $data = [
            'title'       => 'Manage Articles | TuneLog',
            'pageHeading' => 'MANAGE ARTICLES.',
            'articles'    => $builder->paginate($perPage),
            'pager'       => $articleModel->pager,
            'search'      => $search,
            'status'      => $status,
            'total'       => $articleModel->pager->getTotal(),
        ];

        return view('admin/articles/index', $data);
    }

    public function create()
    {
        $data = [
            'title'       => 'Add Article | TuneLog',
            'pageHeading' => 'ADD NEW ARTICLE.',
        ];

        return view('admin/articles/create', $data);
    }

    public function store()
    {
        // Validate submitted form data
        $rules = [
            'title'       => 'required|max_length[255]',
            'category'    => 'permit_empty|max_length[255]',
            'excerpt'     => 'permit_empty',
            'cover_image' => 'permit_empty|valid_url',
            'content'     => 'required',
            'status'      => 'required|in_list[draft,published]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $articleModel = new ArticleModel();

        // Generate URL-friendly slug
        helper('url');

        $baseSlug = url_title(
            trim((string) $this->request->getPost('title')),
            '-',
            true
        );

        $slug    = $baseSlug;
        $counter = 2;

        // Ensure the slug is unique
        while ($articleModel->where('slug', $slug)->first()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $status = $this->request->getPost('status');
        $content = rich_text_sanitize((string) $this->request->getPost('content'));

        if (! rich_text_has_content($content)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['content' => 'Article content is required.']);
        }

        // Prepare article data
        $articleData = [
            'admin_id'     => session()->get('admin_id'),
            'title'        => trim((string) $this->request->getPost('title')),
            'slug'         => $slug,
            'category'     => trim((string) $this->request->getPost('category')) ?: null,
            'excerpt'      => trim((string) $this->request->getPost('excerpt')) ?: null,
            'cover_image'  => trim((string) $this->request->getPost('cover_image')) ?: null,
            'content'      => $content,
            'status'       => $status,
            'published_at' => $status === 'published'
                ? date('Y-m-d H:i:s')
                : null,
        ];

        // Insert article into database
        if (! $articleModel->insert($articleData)) {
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

        if (! $article) {
            return redirect()->to('/admin/articles')
                ->with('error', 'Article not found.');
        }

        $data = [
            'title'       => 'Edit Article | TuneLog',
            'pageHeading' => 'EDIT ARTICLE.',
            'article'     => $article,
        ];

        return view('admin/articles/edit', $data);
    }

    public function update($id)
    {
        $articleModel = new ArticleModel();
        $article = $articleModel->find($id);

        if (! $article) {
            return redirect()->to('/admin/articles')
                ->with('error', 'Article not found.');
        }

        $rules = [
            'title'       => 'required|max_length[255]',
            'category'    => 'permit_empty|max_length[255]',
            'excerpt'     => 'permit_empty',
            'cover_image' => 'permit_empty|valid_url',
            'content'     => 'required',
            'status'      => 'required|in_list[draft,published]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        helper('url');

        $title    = trim((string) $this->request->getPost('title'));
        $baseSlug = $article['slug'];

        // Preserve existing article URLs by default; regenerate only when a title
        // change produces a different slug or the current slug is missing.
        if ($title !== (string) $article['title'] || empty($article['slug'])) {
            $baseSlug = url_title($title, '-', true);
        }

        $slug    = $baseSlug;
        $counter = 2;

        while ($articleModel->where('slug', $slug)->where('id !=', $id)->first()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $status = $this->request->getPost('status');
        $content = rich_text_sanitize((string) $this->request->getPost('content'));

        if (! rich_text_has_content($content)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['content' => 'Article content is required.']);
        }

        $articleData = [
            'title'        => $title,
            'slug'         => $slug,
            'category'     => trim((string) $this->request->getPost('category')) ?: null,
            'excerpt'      => trim((string) $this->request->getPost('excerpt')) ?: null,
            'cover_image'  => trim((string) $this->request->getPost('cover_image')) ?: null,
            'content'      => $content,
            'status'       => $status,
            'published_at' => $status === 'published'
                ? ($article['published_at'] ?? date('Y-m-d H:i:s'))
                : null,
        ];

        if (! $articleModel->update($id, $articleData)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update article.');
        }

        return redirect()->to('/admin/articles')
            ->with('success', 'Article updated successfully.');
    }
    public function delete($id)
    {
        $articleModel = new ArticleModel();

        $article = $articleModel->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        if (! $articleModel->delete($id)) {
            return redirect()->back()
                ->with('error', 'Unable to delete the article.');
        }

        return redirect()->to('/admin/articles')
            ->with('success', 'Article deleted successfully.');
    }

    public function bulkAction()
    {
        $action = $this->request->getPost('action');
        $ids = $this->request->getPost('ids');

        if (! is_array($ids) || empty($ids)) {
            return redirect()->back()
                ->with('error', 'No articles were selected.');
        }

        $ids = array_values(array_filter(array_map('intval', $ids)));

        if (empty($ids)) {
            return redirect()->back()
                ->with('error', 'No valid articles were selected.');
        }

        $articleModel = new ArticleModel();
        $deleted = 0;
        $updated = 0;

        switch ($action) {
            case 'delete':
                foreach ($ids as $id) {
                    $article = $articleModel->find($id);

                    if (! $article) {
                        continue;
                    }

                    if ($articleModel->delete($id)) {
                        $deleted++;
                    }
                }

                return redirect()->to('/admin/articles')
                    ->with('success', "$deleted article(s) deleted successfully.");

            case 'publish':
                $now = date('Y-m-d H:i:s');

                foreach ($ids as $id) {
                    $article = $articleModel->find($id);

                    if (! $article) {
                        continue;
                    }

                    $publishedAt = $article['published_at'] ?? $now;

                    if ($articleModel->update($id, [
                        'status'       => 'published',
                        'published_at' => $publishedAt,
                    ])) {
                        $updated++;
                    }
                }

                return redirect()->to('/admin/articles')
                    ->with('success', "$updated article(s) updated successfully.");

            case 'draft':
                foreach ($ids as $id) {
                    $article = $articleModel->find($id);

                    if (! $article) {
                        continue;
                    }

                    if ($articleModel->update($id, [
                        'status'       => 'draft',
                        'published_at' => null,
                    ])) {
                        $updated++;
                    }
                }

                return redirect()->to('/admin/articles')
                    ->with('success', "$updated article(s) updated successfully.");

            default:
                return redirect()->back()
                    ->with('error', 'Invalid bulk action.');
        }
    }
}