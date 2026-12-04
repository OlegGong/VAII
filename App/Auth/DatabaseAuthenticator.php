<?php

namespace App\Auth;

use App\Configuration;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\App;
use Framework\Core\IIdentity;
use Framework\DB\Connection;
use PDO;

class DatabaseAuthenticator extends SessionAuthenticator
{
    public function __construct(App $app)
    {
        parent::__construct($app);
    }

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT username, password_hash, `role` FROM users WHERE username = ?'
        );
        $statement->execute([$username]);
        $users = $statement->fetchAll(PDO::FETCH_ASSOC);
        $user = $users[0] ?? false;

        if ($user === false || !password_verify($password, $user['password_hash'])) {
            return null;
        }

        return new UserIdentity($user['username'], $user['role']);
    }
}
