<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Repository\CandidateRepository;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Tool\View;

class CandidateController
{
    private SessionService $sessionService;
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;
    private CandidateRepository $candidateRepository;

    public function __construct()
    {
        $connection = Database::getConnection();
        $this->userRepository = new UserRepository($connection);
        $this->sessionRepository = new SessionRepository($connection);
        $this->candidateRepository = new CandidateRepository($connection);
        $this->sessionService = new SessionService($this->sessionRepository, $this->userRepository);
    }

    public function viewJobs()
    {
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['orderBy'] ?? 'ASC';
        $keyword = $_GET['keyword'] ?? '';

        View::render(
            'Candidate/Jobs',
            $this->sessionService->current(),
            'Jobs',
            isNeedCssJsFileForFilterData: true,
            data: $this->candidateRepository->getAllJobs($page, $orderBy, $keyword),
            cssFile: 'Candidate/Jobs'
        );
    }

    public function viewApplied()
    {
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['orderBy'] ?? 'ASC';
        $keyword = $_GET['keyword'] ?? '';

        View::render(
            'Candidate/Applied',
            $this->sessionService->current(),
            'Applied',
            isNeedCssJsFileForFilterData: true,
            data: $this->candidateRepository->getAllJobs($page, $orderBy, $keyword),
            cssFile: 'Candidate/Applied'
        );
    }
}
