<?php

namespace ilhamrhmtkbr\App\Repository;

use ilhamrhmtkbr\App\Domain\CompanyOfficeRecruitments;

class CandidateRepository
{
    private \PDO $connection;

    public function __construct(\PDO $connection)
    {
        $this->connection = $connection;
    }

    public function findAllJobs(?int $page = 1, ?string $orderBy = 'DESC', ?string $keyword = ''): array
    {
        $itemsPerPage = 5;
        $offset = ($page - 1) * $itemsPerPage;

        $orderBy = strtoupper($orderBy);
        if (!in_array($orderBy, ['ASC', 'DESC'])) {
            $orderBy = 'DESC';
        }

        $countStatement = $this->connection->prepare("SELECT COUNT(*) AS total
            FROM company_office_recruitments
            WHERE job_title LIKE :keyword");
        $countStatement->bindValue(':keyword', "%$keyword%", \PDO::PARAM_STR);
        $countStatement->execute();

        $totalRows = $countStatement->fetch(\PDO::FETCH_ASSOC)['total'] ?? 0;
        $totalPage = ceil($totalRows / $itemsPerPage);

        $statement = $this->connection->prepare("SELECT id, user_id, title, description, job_title, picture, created_at
            FROM company_office_recruitments
            WHERE job_title LIKE :keyword
            ORDER BY id $orderBy
            LIMIT $itemsPerPage OFFSET $offset");
        $statement->bindValue(':keyword', "%$keyword%", \PDO::PARAM_STR);

        $results = [];
        try {
            $statement->execute();

            while ($row = $statement->fetch(\PDO::FETCH_ASSOC)) {
                $profilePortfolio = new CompanyOfficeRecruitments();
                $profilePortfolio->id = $row['id'];
                $profilePortfolio->job_title = $row['job_title'];
                $profilePortfolio->department_id = $row['department_id'];
                $profilePortfolio->job_description = $row['job_description'];
                $profilePortfolio->status = $row['status'];
                $profilePortfolio->created_at = $row['created_at'];
                $profilePortfolio->updated_at = $row['updated_at'];

                $results[] = $profilePortfolio;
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
