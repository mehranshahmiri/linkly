<?php

namespace App\Controllers;

use App\Models\LinkModel;
use App\Models\UserModel;

/** JSON API for one account, signed in with "Authorization: Bearer <token>". No cookies are used. */
class Api extends BaseController
{
    private array $user = [];

    public function _remap(string $method, string ...$params)
    {
        $token = preg_match('/^Bearer\s+(lk_[a-f0-9]{48})$/', trim($this->request->getHeaderLine('Authorization')), $m) ? $m[1] : '';
        $user  = $token === '' ? null : model(UserModel::class)->where('api_hash', hash('sha256', $token))->first();
        if (! $user) {
            if (! service('throttler')->check('apifail-' . md5($this->request->getIPAddress()), 20, 600)) {
                return $this->fail(429, 'Too many failed requests. Try again later.');
            }

            return $this->fail(401, 'Missing or wrong API token.')->setHeader('WWW-Authenticate', 'Bearer');
        }
        if (! service('throttler')->check('api-' . $user['id'], 120, 60)) {
            return $this->fail(429, 'Rate limit is 120 requests a minute.');
        }
        $this->user = $user;

        return $this->{$method}(...$params);
    }

    public function me()
    {
        if ($this->request->is('patch')) {
            $in   = $this->input();
            $save = [];
            foreach (['name' => 60, 'bio' => 200, 'place' => 60] as $field => $max) {
                if (isset($in[$field]) && is_string($in[$field])) {
                    $save[$field] = mb_substr(trim($in[$field]), 0, $max);
                }
            }
            if (isset($in['theme'])) {
                if (! is_string($in['theme']) || ! isset(UserModel::THEMES[$in['theme']])) {
                    return $this->fail(422, 'Theme must be one of: ' . implode(', ', array_keys(UserModel::THEMES)) . '.');
                }
                $save['theme'] = $in['theme'];
            }
            if (! $save) {
                return $this->fail(422, 'Send name, bio, place or theme.');
            }
            model(UserModel::class)->update($this->user['id'], $save);
            $this->user = model(UserModel::class)->find($this->user['id']);
        }
        $u     = $this->user;
        $links = $this->all();

        return $this->response->setJSON(['handle' => $u['handle'], 'url' => base_url($u['handle']), 'name' => $u['name'],
            'bio' => $u['bio'], 'place' => $u['place'], 'theme' => $u['theme'], 'views' => (int) $u['views'],
            'clicks' => array_sum(array_column($links, 'clicks')), 'links' => count($links)]);
    }

    public function links()
    {
        if (! $this->request->is('post')) {
            return $this->response->setJSON(['links' => $this->all()]);
        }
        $links = model(LinkModel::class);
        $mine  = $links->of((int) $this->user['id']);
        if (count($mine) >= LinkModel::MAX) {
            return $this->fail(422, 'You can have up to ' . LinkModel::MAX . ' links.');
        }
        $in    = $this->input();
        $title = $this->title($in['title'] ?? null);
        $url   = is_string($in['url'] ?? null) ? LinkModel::clean($in['url']) : '';
        if ($title === '' || $url === '') {
            return $this->fail(422, 'Send a title and a valid web address, mailto: or tel: link in url.');
        }
        $id = $links->insert(['user_id' => $this->user['id'], 'title' => $title, 'url' => $url,
            'position' => $mine ? end($mine)['position'] + 1 : 1]);

        return $this->response->setStatusCode(201)->setJSON($this->shape($links->find($id)));
    }

    public function link(string $id)
    {
        $links = model(LinkModel::class);
        $link  = $links->where('user_id', $this->user['id'])->find((int) $id);
        if (! $link) {
            return $this->fail(404, 'No link with that id.');
        }
        if ($this->request->is('delete')) {
            $links->delete($link['id']);

            return $this->response->setJSON(['deleted' => (int) $link['id']]);
        }
        $in   = $this->input();
        $save = [];
        if (isset($in['title'])) {
            $save['title'] = $this->title($in['title']);
        }
        if (isset($in['url'])) {
            $save['url'] = is_string($in['url']) ? LinkModel::clean($in['url']) : '';
        }
        if (! $save || in_array('', $save, true)) {
            return $this->fail(422, 'Send a title or a valid url.');
        }
        $links->update($link['id'], $save);

        return $this->response->setJSON($this->shape($links->find($link['id'])));
    }

    public function order()
    {
        $links = model(LinkModel::class);
        $mine  = array_map('intval', array_column($links->of((int) $this->user['id']), 'id'));
        $ids   = $this->input()['ids'] ?? null;
        $ids   = is_array($ids) ? array_map('intval', array_values($ids)) : [];
        $a     = $ids;
        sort($a);
        sort($mine);
        if (! $ids || $a !== $mine) {
            return $this->fail(422, 'ids must list every one of your link ids exactly once.');
        }
        foreach ($ids as $pos => $id) {
            $links->update($id, ['position' => $pos + 1]);
        }

        return $this->response->setJSON(['links' => $this->all()]);
    }

    private function all(): array
    {
        return array_map($this->shape(...), model(LinkModel::class)->of((int) $this->user['id']));
    }

    private function shape(array $l): array
    {
        return ['id' => (int) $l['id'], 'title' => $l['title'], 'url' => $l['url'], 'clicks' => (int) ($l['clicks'] ?? 0)];
    }

    private function title(mixed $v): string
    {
        return is_string($v) ? mb_substr(trim($v), 0, 80) : '';
    }

    private function input(): array
    {
        if (str_contains($this->request->getHeaderLine('Content-Type'), 'json')) {
            $data = json_decode((string) $this->request->getBody(), true);

            return is_array($data) ? $data : [];
        }

        return $this->request->is('post') ? (array) $this->request->getPost() : (array) $this->request->getRawInput();
    }

    private function fail(int $status, string $message)
    {
        return $this->response->setStatusCode($status)->setJSON(['error' => $message]);
    }
}
