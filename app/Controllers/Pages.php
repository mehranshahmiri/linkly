<?php

namespace App\Controllers;

use App\Models\LinkModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    public function home()
    {
        return view('home', ['title' => 'One link for everything you share']);
    }

    public function legal(string $page)
    {
        $titles = ['privacy' => 'Privacy policy', 'cookies' => 'Cookie policy', 'data' => 'Data policy', 'terms' => 'Terms of service'];

        return view('legal/' . $page, ['title' => $titles[$page]]);
    }

    public function sitemap()
    {
        $urls = ['', 'signup', 'developers', 'privacy', 'cookie-policy', 'data-policy', 'terms'];
        // Only pages that have at least one link.
        $users = model(UserModel::class)->select('handle')->whereIn('id', static fn ($b) => $b->select('user_id')->from('links'))->findAll(5000);
        $xml   = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach (array_merge($urls, array_column($users, 'handle')) as $path) {
            $xml .= '<url><loc>' . esc(base_url($path)) . '</loc></url>';
        }

        return $this->response->setContentType('application/xml')->setBody($xml . '</urlset>');
    }

    public function developers()
    {
        return view('developers', ['title' => 'API and command line']);
    }

    public function show(string $handle)
    {
        $users = model(UserModel::class);
        $user  = $users->where('handle', strtolower($handle))->first() ?? throw PageNotFoundException::forPageNotFound();
        if ((int) session('uid') !== (int) $user['id']) {
            $users->builder()->where('id', $user['id'])->increment('views');
        }

        $view = $user['theme'] === 'artist' ? 'themes/artist' : 'page';

        return view($view, ['user' => $user, 'links' => model(LinkModel::class)->of((int) $user['id'])]);
    }

    public function go(string $id)
    {
        $links = model(LinkModel::class);
        $link  = $links->find((int) $id) ?? throw PageNotFoundException::forPageNotFound();
        $links->builder()->where('id', $link['id'])->increment('clicks');

        return redirect()->to($link['url'], 302);
    }
}
