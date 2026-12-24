<?php
/** Registration, login, "remember me" and password reset. */
class User
{
    public function __construct(private Database $db) {}

    public function findByEmail(string $email): ?array
    {
        return $this->db->one('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public function register(string $name, string $email, string $phone, string $password): int
    {
        $this->db->run(
            'INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)',
            [$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]
        );
        return $this->db->lastId();
    }

    public function login(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        return ($user && password_verify($password, $user['password_hash'])) ? $user : null;
    }

    public function startSession(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    /** Store a random token in a cookie; only its hash goes in the database. */
    public function remember(int $userId): void
    {
        $token = bin2hex(random_bytes(32));
        $this->db->run(
            'UPDATE users SET remember_hash = ?, remember_expires = DATE_ADD(NOW(), INTERVAL 30 DAY) WHERE id = ?',
            [hash('sha256', $token), $userId]
        );
        $this->cookie($userId . ':' . $token, time() + 30 * 86400);
    }

    public function loginFromCookie(): void
    {
        [$id, $token] = array_pad(explode(':', (string) ($_COOKIE['bhl_remember'] ?? ''), 2), 2, '');
        if ($id === '' || $token === '') {
            return;
        }
        $user = $this->db->one('SELECT * FROM users WHERE id = ? AND remember_expires > NOW()', [(int) $id]);
        if ($user && $user['remember_hash'] && hash_equals($user['remember_hash'], hash('sha256', $token))) {
            $this->startSession((int) $user['id']);
        }
    }

    public function forget(int $userId): void
    {
        $this->db->run('UPDATE users SET remember_hash = NULL, remember_expires = NULL WHERE id = ?', [$userId]);
        $this->cookie('', time() - 3600);
    }

    public function createResetToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $this->db->run(
            'UPDATE users SET reset_hash = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE id = ?',
            [hash('sha256', $token), $userId]
        );
        return $token;
    }

    public function findByResetToken(string $token): ?array
    {
        return $this->db->one(
            'SELECT * FROM users WHERE reset_hash = ? AND reset_expires > NOW()',
            [hash('sha256', $token)]
        );
    }

    public function setPassword(int $userId, string $password): void
    {
        $this->db->run(
            'UPDATE users SET password_hash = ?, reset_hash = NULL, reset_expires = NULL,
             remember_hash = NULL, remember_expires = NULL WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $userId]
        );
    }

    private function cookie(string $value, int $expires): void
    {
        setcookie('bhl_remember', $value, [
            'expires'  => $expires,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
    }
}
