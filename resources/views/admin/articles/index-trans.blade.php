<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ __('pages/admin/articles.all_articles_translations') }}</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>#{{ __('pages/admin/articles.id') }}</th>
                <th>#{{ __('pages/admin/articles.article_id') }}</th>
                <th>{{ __('pages/admin/articles.slug') }}</th>
                <th>{{ __('pages/admin/articles.language_code') }}</th>
                <th>{{ __('pages/admin/articles.title') }}</th>
                <th>{{ __('pages/admin/articles.description') }}</th>
                <th>{{ __('pages/admin/articles.meta_title') }}</th>
                <th>{{ __('pages/admin/articles.meta_description') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($articles_trans as $article_trans)
            <tr>
                <td>{{$article_trans['id']}}</td>
                <td>{{$article_trans['article_id']}}</td>
                <td>{{$article_trans['slug']}}</td>
                <td>{{$article_trans['locale']}}</td>
                <td>{{$article_trans['title']}}</td>
                <td>{{$article_trans['description']}}</td>
                <td>{{$article_trans['meta_title']}}</td>
                <td>{{$article_trans['meta_description']}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br />
</body>
</html>