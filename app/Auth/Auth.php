<?php
declare(strict_types=1);

namespace VCCHub\Auth;

use PDO;
use RuntimeException;
use VCCHub\Services\Mailer;

final class Auth
{
    public static function register(PDO $pdo, string $name, string $email, string $password): int
    {
        $name = trim($name);
        $email = strtolower(trim($email));
        preg_match_all('/./us', $name, $nameChars);\n        if ($name === '' || count($nameChars[0] ?? []) > 160) {
            throw new RuntimeException('Enter your full name (maximum 160 characters).');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
            throw new RuntimeException('Enter a valid email address.');
        }
        if (strlen($password) < 12 || strlen($password) > 200) {
            throw new RuntimeException('Use a password between 12 and 200 characters.');
        }

        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);
        if ($check->fetch()) {
            throw new RuntimeException('An account with this email already exists.');
        }

        $publicId = self::publicId();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO users (public_id,email,password_hash,full_name,status,role) VALUES (?,?,?,?, 'pending','customer')");
            $stmt->execute([$publicId, $email, password_hash($password, PASSWORD_DEFAULT), $name]);
            $userId = (int)$pdo->lastInsertId();
            $token = bin2hex(random_bytes(32));
            $save = $pdo->prepare('INSERT INTO email_verification_tokens (user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(UTC_TIMESTAMP(), INTERVAL 24 HOUR))');
            $save->execute([$userId, hash('sha256', $token)]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($e instanceof \PDOException && (string)$e->getCode() === '23000') {
                throw new RuntimeException('An account with this email already exists.');
            }
            throw $e;
        }

        $url = self::baseUrl() . '/verify-email.php?token=' . rawurlencode($token);
        $sent = Mailer::send($email, 'Verify your VCCHub email', '<p>Hello ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p><p>Verify your email to activate your VCCHub account:</p><p><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Verify email address</a></p><p>This link expires in 24 hours.</p>');
        if (!$sent) {
            throw new RuntimeException('Your account was created, but the verification email could not be delivered. Contact support.');
        }
        return $userId;
    }

    public static function login(PDO $pdo, string $email, string $password): bool
    {
        $email = strtolower(trim($email));
        $emailHash = hash('sha256', $email);
        $ipHash = hash('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        $attempts = $pdo->prepare('SELECT COUNT(*) FROM auth_login_attempts WHERE (email_hash = ? OR ip_hash = ?) AND attempted_at > DATE_SUB(UTC_TIMESTAMP(), INTERVAL 15 MINUTE)');
        $attempts->execute([$emailHash, $ipHash]);
        if ((int)$attempts->fetchColumn() >= 12) {
            throw new RuntimeException('Too many sign-in attempts. Please wait 15 minutes and try again.');
        }

        $stmt = $pdo->prepare('SELECT id,email,password_hash,full_name,role,status,email_verified_at FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $log = $pdo->prepare('INSERT INTO auth_login_attempts (email_hash,ip_hash) VALUES (?,?)');
            $log->execute([$emailHash, $ipHash]);
            throw new RuntimeException('Email or password is incorrect.');
        }
        if ($user['status'] !== 'active' || empty($user['email_verified_at'])) {
            throw new RuntimeException('Please verify your email before signing in.');
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $rehash = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $rehash->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        $clear = $pdo->prepare('DELETE FROM auth_login_attempts WHERE email_hash = ?');
        $clear->execute([$emailHash]);
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'role' => $user['role'],
        ];
        return true;
    }

    public static function verifyEmail(PDO $pdo, string $token): bool
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) return false;
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id,user_id FROM email_verification_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > UTC_TIMESTAMP() FOR UPDATE');
            $stmt->execute([hash('sha256', $token)]);
            $record = $stmt->fetch();
            if (!$record) { $pdo->rollBack(); return false; }
            $update = $pdo->prepare("UPDATE users SET status='active', email_verified_at=UTC_TIMESTAMP() WHERE id=? AND status='pending'");
            $update->execute([$record['user_id']]);
            $used = $pdo->prepare('UPDATE email_verification_tokens SET used_at=UTC_TIMESTAMP() WHERE user_id=? AND used_at IS NULL');
            $used->execute([$record['user_id']]);
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public static function requestPasswordReset(PDO $pdo, string $email): void
    {
        $email = strtolower(trim($email));
        $stmt = $pdo->prepare("SELECT id,email,full_name FROM users WHERE email=? AND status='active' LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user) return;
        $token = bin2hex(random_bytes(32));
        $save = $pdo->prepare('INSERT INTO password_reset_tokens (user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR))');
        $save->execute([$user['id'], hash('sha256', $token)]);
        $url = self::baseUrl() . '/reset-password.php?token=' . rawurlencode($token);
        Mailer::send($user['email'], 'Reset your VCCHub password', '<p>Hello ' . htmlspecialchars((string)$user['full_name'], ENT_QUOTES, 'UTF-8') . ',</p><p><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Reset your password</a></p><p>This link expires in one hour.</p>');
    }

    public static function resetPassword(PDO $pdo, string $token, string $password): bool
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token) || strlen($password) < 12 || strlen($password) > 200) return false;
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT id,user_id FROM password_reset_tokens WHERE token_hash=? AND used_at IS NULL AND expires_at > UTC_TIMESTAMP() FOR UPDATE');
            $stmt->execute([hash('sha256', $token)]);
            $record = $stmt->fetch();
            if (!$record) { $pdo->rollBack(); return false; }
            $update = $pdo->prepare('UPDATE users SET password_hash=? WHERE id=?');
            $update->execute([password_hash($password, PASSWORD_DEFAULT), $record['user_id']]);
            $used = $pdo->prepare('UPDATE password_reset_tokens SET used_at=UTC_TIMESTAMP() WHERE user_id=? AND used_at IS NULL');
            $used->execute([$record['user_id']]);
            $pdo->commit();
            return true;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }

    public static function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
    }

    public static function requireUser(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
        return $_SESSION['user'];
    }

    public static function publicId(): string
    {
        $alphabet = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
        $bytes = random_bytes(16);
        $id = '';
        for ($i = 0; $i < 26; $i++) $id .= $alphabet[ord($bytes[$i % 16]) % strlen($alphabet)];
        return $id;
    }

    private static function baseUrl(): string
    {
        return rtrim(getenv('APP_URL') ?: 'http://localhost/vcchub/public', '/');
    }
}
