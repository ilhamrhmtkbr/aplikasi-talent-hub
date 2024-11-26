<?php

namespace ilhamrhmtkbr\App\Repository\User;

use ilhamrhmtkbr\App\Domain\User\Session;

class SessionRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function create(Session $session): Session
    {
        $statement = $this->connection->prepare("INSERT INTO sessions(user_id) VALUES (?)");
        $statement->execute([$session->user_id]);
        return $session;
    }

    public function findByUserId(int $userId): ?Session
    {
        $statement = $this->connection->prepare("SELECT user_id FROM sessions WHERE user_id = ?");
        $statement->execute([$userId]);

        try {
            if ($row = $statement->fetch()) {
                $session = new Session();
                $session->user_id = $row['user_id'];

                return $session;
            } else {
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function deleteById(int $id): void
    {
        $statement = $this->connection->prepare("DELETE FROM sessions WHERE user_id = ?");
        $statement->execute([$id]);
    }

    public function deleteAll(): void
    {
        $this->connection->exec("DELETE FROM sessions");
    }
}
