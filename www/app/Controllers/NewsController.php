<?php
require_once __DIR__ . '/../../app/Models/News.php';

class NewsController
{
    public static function index(int $page = 1, int $perPage = 4): array
    {
        $model = new News();
        $news = $model->paginate($page, $perPage);
        $total = $model->count();
        $latest = $model->latest();
        return [
            'news_list' => $news,
            'total' => $total,
            'latest' => $latest,
        ];
    }

    public static function show(int $id)
    {
        $model = new News();
        return $model->find($id);
    }
}
