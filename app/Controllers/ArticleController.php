<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ArticleController extends BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $search   = trim((string) $this->request->getGet('search'));
        $category = trim((string) $this->request->getGet('category'));

        $builder = $this->articleModel
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'excerpt',
                'cover_image',
                'content',
                'published_at',
            ])
            ->where('status', 'published');

        if ($search !== '') {
            $builder
                ->groupStart()
                    ->like('title', $search)
                    ->orLike('excerpt', $search)
                    ->orLike('category', $search)
                ->groupEnd();
        }

        if ($category !== '') {
            $builder->where('category', $category);
        }

        service('pager')->only(['search', 'category']);

        $articles = $builder
            ->orderBy('published_at', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->paginate(9, 'articles');

        $categories = $this->articleModel
            ->select('category')
            ->where('status', 'published')
            ->where('category IS NOT NULL')
            ->where('category !=', '')
            ->groupBy('category')
            ->orderBy('category', 'ASC')
            ->findColumn('category') ?? [];

        $featuredArticle = null;

        if (! empty($articles) && $search === '' && $category === '' && $this->articleModel->pager->getCurrentPage('articles') === 1) {
            $featuredArticle = array_shift($articles);
        }

        $data = [
            'title'           => 'Articles | TuneLog',
            'articles'        => $articles,
            'featuredArticle' => $featuredArticle,
            'pager'           => $this->articleModel->pager,
            'search'          => $search,
            'selectedCategory' => $category,
            'categories'      => $categories,
            'metaDescription' => 'Opinions, essays, rankings and conversations about the music that keeps us listening.',
        ];

        return view('articles/index', $data);
    }

    public function show($slug)
    {
        $article = $this->articleModel
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'excerpt',
                'cover_image',
                'content',
                'published_at',
                'updated_at',
            ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        $moreBuilder = $this->articleModel
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'excerpt',
                'cover_image',
                'content',
                'published_at',
            ])
            ->where('status', 'published')
            ->where('id !=', $article['id']);

        if (! empty($article['category'])) {
            $moreBuilder->where('category', $article['category']);
        }

        $moreArticles = $moreBuilder
            ->orderBy('published_at', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();

        if (count($moreArticles) < 3) {
            $excludeIds = array_merge([$article['id']], array_column($moreArticles, 'id'));

            $fallbackArticles = $this->articleModel
                ->select([
                    'id',
                    'title',
                    'slug',
                    'category',
                    'excerpt',
                    'cover_image',
                    'content',
                    'published_at',
                ])
                ->where('status', 'published')
                ->whereNotIn('id', $excludeIds)
                ->orderBy('published_at', 'DESC')
                ->orderBy('created_at', 'DESC')
                ->limit(3 - count($moreArticles))
                ->findAll();

            $moreArticles = array_merge($moreArticles, $fallbackArticles);
        }

        $data = [
            'title'           => $article['title'] . ' | TuneLog',
            'article'         => $article,
            'moreArticles'    => $moreArticles,
            'metaDescription' => $article['excerpt'] ?: mb_substr(trim(strip_tags((string) $article['content'])), 0, 160),
            'metaImage'       => $article['cover_image'] ?? null,
            'metaType'        => 'article',
        ];

        return view('articles/show', $data);
    }
}