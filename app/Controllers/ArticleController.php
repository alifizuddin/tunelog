<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class ArticleController extends BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $articles = $this->articleModel
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'excerpt',
                'cover_image',
                'published_at',
            ])
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Articles | TuneLog',
            'articles' => $articles,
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
            ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (!$article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Article not found');
        }

        $data = [
            'title' => esc($article['title']) . ' | TuneLog',
            'article' => $article,
        ];

        return view('articles/show', $data);
    }
}