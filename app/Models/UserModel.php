<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const THEMES = ['light' => 'Light', 'dark' => 'Dark', 'purple' => 'Purple', 'artist' => 'Artist'];

    // Handles that would clash with the site's own addresses or could pass as official.
    public const RESERVED = ['admin', 'api', 'assets', 'about', 'blog', 'contact', 'cookies', 'dashboard', 'data', 'legal', 'cli', 'developers', 'docs', 'features', 'openapi', 'llms', 'go', 'help', 'home', 'index',
        'linkly', 'login', 'logout', 'privacy', 'root', 'signup', 'support', 'terms', 'www'];

    protected $table         = 'users';
    protected $allowedFields = ['handle', 'email', 'password', 'name', 'bio', 'theme', 'api_hash', 'photo', 'photo_x', 'place'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
}
