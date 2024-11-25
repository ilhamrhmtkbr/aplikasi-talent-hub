<?php

namespace ilhamrhmtkbr\App\Repository\User;

use ilhamrhmtkbr\App\Domain\User\User;

class UserRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(User $user): User
    {
        $statement = $this->connection->prepare("INSERT INTO employee(id, email, password) VALUES (?, ?, ?)");
        $statement->execute([
            $user->id,
            $user->email,
            $user->password
        ]);

        return $user;
    }
}
