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
        $statement = $this->connection->prepare("INSERT INTO employees(email, password) VALUES (?, ?)");
        $statement->execute([
            $user->email,
            $user->password
        ]);
        $user->id = $this->connection->lastInsertId();

        return $user;
    }

    public function update(User $user): User
    {
        $statement = $this->connection->prepare("UPDATE employees SET 
                                                        name = ? , 
                                                        email = ? , 
                                                        password = ? , 
                                                        image = ? ,
                                                        phone = ? , 
                                                        position = ? , 
                                                        department_id = ? , 
                                                        role_id = ? , 
                                                        hire_date = ? , 
                                                        status = ? , 
                                                        created_at = ? , 
                                                        updated_at = ? 
                                                    WHERE id = ?");

        $statement->execute([
            $user->name ?? null,
            $user->email,
            $user->password,
            $user->image ?? null,
            $user->phone ?? null,
            $user->position ?? null,
            $user->department_id ?? null,
            $user->role_id ?? null,
            $user->hire_date ?? null,
            $user->status ?? 'active', // enum 'active' or 'inactive'
            $user->created_at ?? null,
            $user->updated_at ?? null,
            $user->id
        ]);

        return $user;
    }


    public function findByParam(string $param, string $findBy = null): ?User
    {
        if ($findBy == 'id') {
            $statement = $this->connection->prepare("SELECT id, name, email, password, image, phone, position, department_id, role_id, hire_date, status, created_at, updated_at FROM employees WHERE id = ?");
            $statement->execute([$param]);
        } else {
            $statement = $this->connection->prepare("SELECT id, name, email, password, image, phone, position, department_id, role_id, hire_date, status, created_at, updated_at FROM employees WHERE email = ?");
            $statement->execute([$param]);
        }

        try {
            if ($row = $statement->fetch()) {
                $user = new User();
                $user->id = $row['id'];
                $user->name = $row['name'];
                $user->email = $row['email'];
                $user->password = $row['password'];
                $user->image = $row['image'];
                $user->phone = $row['phone'];
                $user->position = $row['position'];
                $user->department_id = $row['department_id'];
                $user->role_id = $row['role_id'];
                $user->hire_date = $row['hire_date'];
                $user->status = $row['status'];
                $user->created_at = $row['created_at'];
                $user->updated_at = $row['updated_at'];
                return $user;
            } else {
                return null;
            }
        } finally {
            $statement->closeCursor();
        }
    }

    public function deleteAll(): void
    {
        $this->connection->exec("DELETE FROM employees");
    }

    public function deleteById(int $id): void
    {
        $statement = $this->connection->prepare("DELETE FROM employees WHERE id = ?");
        $statement->execute([$id]);
    }
}
