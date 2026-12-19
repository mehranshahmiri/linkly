<?php

namespace App\Models;

use CodeIgniter\Model;

class LinkModel extends Model
{
    public const MAX = 50;

    protected $table         = 'links';
    protected $allowedFields = ['user_id', 'title', 'url', 'position'];

    public function of(int $userId): array
    {
        return $this->where('user_id', $userId)->orderBy('position')->orderBy('id')->findAll();
    }

    /** Only web, mail and phone links: never javascript: or data:. Returns '' when not allowed. */
    public static function clean(string $url): string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20"<>\\\\]/', $url)) {
            return '';
        }
        if (preg_match('/^mailto:[^@]+@[^@]+\.[a-z]{2,}$/i', $url) || preg_match('/^tel:\+?[0-9()-]{5,}$/i', $url)) {
            return $url;
        }
        if (! preg_match('#^[a-z][a-z0-9+.-]*:#i', $url)) {
            $url = 'https://' . $url;
        }
        $p = parse_url($url);

        return $p && in_array(strtolower($p['scheme'] ?? ''), ['http', 'https'], true) && str_contains($p['host'] ?? '', '.')
            && ! isset($p['user']) && strlen($url) <= 500 ? $url : '';
    }
}
