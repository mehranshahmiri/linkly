<?php

namespace App\Controllers;

use App\Libraries\Photo;
use App\Models\LinkModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $user = model(UserModel::class)->find(session('uid'));

        return view('dashboard', ['title' => 'Your links', 'user' => $user, 'links' => model(LinkModel::class)->of((int) $user['id'])]);
    }

    public function profile()
    {
        $name  = mb_substr(trim((string) $this->request->getPost('name')), 0, 60);
        $theme = (string) $this->request->getPost('theme');
        model(UserModel::class)->update(session('uid'), [
            'name'  => $name,
            'bio'   => mb_substr(trim((string) $this->request->getPost('bio')), 0, 200),
            'theme' => isset(UserModel::THEMES[$theme]) ? $theme : 'light',
            'place' => mb_substr(trim((string) $this->request->getPost('place')), 0, 60),
        ]);

        return $this->back('Profile saved.');
    }

    public function photo()
    {
        $users = model(UserModel::class);
        $user  = $users->find(session('uid'));
        $save  = ['photo_x' => max(0, min(100, (int) ($this->request->getPost('photo_x') ?? 50)))];
        $file  = $this->request->getFile('photo');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! service('throttler')->check('photo-' . (int) $user['id'], 20, 600)) {
                return $this->back('Too many uploads. Try again in a few minutes.', true);
            }
            $name = $file->isValid() && $file->getSize() <= 8 * 1024 * 1024 ? Photo::save($file->getTempName()) : null;
            if ($name === null) {
                return $this->back('Use a JPG, PNG or WebP picture under 8 MB.', true);
            }
            Photo::delete((string) $user['photo']);
            $save['photo'] = $name;
        }
        $users->update($user['id'], $save);

        return $this->back('Photo saved.');
    }

    public function removePhoto()
    {
        $users = model(UserModel::class);
        Photo::delete((string) $users->find(session('uid'))['photo']);
        $users->update(session('uid'), ['photo' => '']);

        return $this->back('Photo removed.');
    }

    public function add()
    {
        $links = model(LinkModel::class);
        $mine  = $links->of((int) session('uid'));
        if (count($mine) >= LinkModel::MAX) {
            return $this->back('You can have up to ' . LinkModel::MAX . ' links.', true);
        }
        [$title, $url] = $this->input();
        if ($title === '' || $url === '') {
            return $this->back('Enter a title and a valid web address.', true);
        }
        $links->insert(['user_id' => session('uid'), 'title' => $title, 'url' => $url,
            'position' => $mine ? end($mine)['position'] + 1 : 1]);

        return $this->back('Link added.');
    }

    public function update(string $id)
    {
        $link = $this->own($id);
        [$title, $url] = $this->input();
        if ($title === '' || $url === '') {
            return $this->back('Enter a title and a valid web address.', true);
        }
        model(LinkModel::class)->update($link['id'], ['title' => $title, 'url' => $url]);

        return $this->back('Link saved.');
    }

    public function delete(string $id)
    {
        model(LinkModel::class)->delete($this->own($id)['id']);

        return $this->back('Link deleted.');
    }

    public function move(string $id, string $dir)
    {
        $this->own($id);
        $links = model(LinkModel::class);
        $ids   = array_column($links->of((int) session('uid')), 'id');
        $i     = array_search($id, array_map('strval', $ids), true);
        $j     = $dir === 'up' ? $i - 1 : $i + 1;
        if (isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $pos => $linkId) {
                $links->update($linkId, ['position' => $pos + 1]);
            }
        }

        return redirect()->to('/dashboard');
    }

    /** Removes the account, its page and all its links, after the password is confirmed. */
    public function deleteAccount()
    {
        $users = model(UserModel::class);
        $user  = $users->find(session('uid'));
        if (! service('throttler')->check('delete-' . (int) $user['id'], 5, 600)
            || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return $this->back('That password is not right. Nothing was deleted.', true);
        }
        model(LinkModel::class)->where('user_id', $user['id'])->delete();
        $users->delete($user['id']);
        Photo::delete((string) $user['photo']);
        session()->destroy();

        return redirect()->to('/');
    }

    /** New order from drag and drop. Ignored unless it lists exactly the user's own links. */
    public function order()
    {
        $links = model(LinkModel::class);
        $mine  = array_map('intval', array_column($links->of((int) session('uid')), 'id'));
        $ids   = array_map('intval', array_values((array) $this->request->getPost('ids')));
        $a     = $ids;
        sort($a);
        sort($mine);
        if ($a === $mine) {
            foreach ($ids as $pos => $id) {
                $links->update($id, ['position' => $pos + 1]);
            }
        }

        return redirect()->to('/dashboard');
    }

    /** A new API token replaces the old one. Only its hash is stored, so it is shown this once. */
    public function token()
    {
        $token = 'lk_' . bin2hex(random_bytes(24));
        model(UserModel::class)->update(session('uid'), ['api_hash' => hash('sha256', $token)]);

        return $this->back('New API token made. Copy it now.')->with('token', $token);
    }

    public function revoke()
    {
        model(UserModel::class)->update(session('uid'), ['api_hash' => '']);

        return $this->back('API token removed.');
    }

    private function input(): array
    {
        return [mb_substr(trim((string) $this->request->getPost('title')), 0, 80), LinkModel::clean((string) $this->request->getPost('url'))];
    }

    /** The link, only if it belongs to the signed-in user. */
    private function own(string $id): array
    {
        return model(LinkModel::class)->where('user_id', session('uid'))->find((int) $id)
            ?? throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    private function back(string $message, bool $bad = false)
    {
        return redirect()->to('/dashboard')->with($bad ? 'error' : 'ok', $message);
    }
}
