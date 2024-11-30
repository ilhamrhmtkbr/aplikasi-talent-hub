<?php

namespace ilhamrhmtkbr\App\Repository;

use ilhamrhmtkbr\App\Domain\Recruitments;

class CandidateRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function getAllJobs(?int $page = 1, ?string $orderBy = 'DESC', ?string $keyword = ''): array
    {
        $itemsPerPage = 5; // Set items per page
        $offset = ($page - 1) * $itemsPerPage;

        // Validate the $orderBy parameter
        $orderBy = strtoupper($orderBy);
        if (!in_array($orderBy, ['ASC', 'DESC'])) {
            $orderBy = 'DESC'; // Default to DESC
        }

        // Query to get the total count of matching rows
        $countStatement = $this->connection->prepare("
        SELECT COUNT(*) AS total
        FROM recruitments
        WHERE job_title LIKE :keyword OR description LIKE :keyword
    ");
        $countStatement->bindValue(':keyword', "%$keyword%", \PDO::PARAM_STR);
        $countStatement->execute();
        $totalRows = $countStatement->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;

        // Calculate total pages
        $totalPage = ceil($totalRows / $itemsPerPage);

        // Query to get paginated results
        $statement = $this->connection->prepare("
        SELECT id, job_title, description, status, updated_at
        FROM recruitments
        WHERE job_title LIKE :keyword OR description LIKE :keyword
        ORDER BY id $orderBy
        LIMIT :limit OFFSET :offset
    ");

        // Bind parameters
        $statement->bindValue(':keyword', "%$keyword%", \PDO::PARAM_STR);
        $statement->bindValue(':limit', $itemsPerPage, \PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, \PDO::PARAM_INT);

        $results = [];

        try {
            $statement->execute();

            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
                $recruitment = new Recruitments();
                $recruitment->id = $row['id'];
                $recruitment->job_title = $row['job_title'];
                $recruitment->description = $row['description'];
                $recruitment->status = $row['status'];
                $recruitment->updated_at = $row['updated_at'];
                $results[] = $recruitment;
            }
        } finally {
            $statement->closeCursor();
        }

        return [
            'total-page' => $totalPage,
            'results' => $results
        ];
    }
}
