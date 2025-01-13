<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Facade\Request;
use ilhamrhmtkbr\App\Helper\Components\AlertWithCloseHelper;
use ilhamrhmtkbr\App\Repository\CandidateRepository;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\CandidateService;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Tool\View;

class CandidateController
{
    private SessionService $sessionService;
    private CandidateService $candidateService;
    private CandidateRepository $candidateRepository;

    public function __construct()
    {
        $connection = Database::getConnection();
        $userRepository = new UserRepository($connection);
        $sessionRepository = new SessionRepository($connection);
        $this->candidateRepository = new CandidateRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $userRepository);
        $this->candidateService = new CandidateService($userRepository, $this->sessionService);
    }

    public function viewJobs()
    {
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $orderBy = isset($_GET['orderBy']) ? $_GET['orderBy'] : 'ASC';
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

        View::render(
            'Candidate/Jobs',
            $this->sessionService->current(),
            'Jobs',
            isNeedCssJsFileForFilterData: true,
            data: $this->candidateRepository->findAllJobs($page, $orderBy, $keyword)
        );
    }

    public function viewJob()
    {
        if (!isset($_GET['id'])) {
            View::redirect('/candidate/jobs');
        }

        View::render(
            'Candidate/Job',
            $this->sessionService->current(),
            'Job',
            true,
            data: $this->candidateRepository->findOneJob($_GET['id'])
        );
    }

    public function postJob(Request $request)
    {
        try {
            $this->candidateService->createJobApply($request);
            $successData = AlertWithCloseHelper::setAlertData('success', 'Success apply job', 'success-apply-job');
            $sessionFlash = ['float' => $successData];
            View::redirect('/candidate/applied')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = AlertWithCloseHelper::setAlertData('danger', $exception->getErrors()['float'] ?? null, 'error-apply-job');
            $sessionFlash = ['float' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/candidate/job?id=' . $_POST['id'])->withSessionFlash($sessionFlash);
        }
    }

    public function viewApplied()
    {
        $user = $this->sessionService->current();
        $page = isset($_GET['page']) ? $_GET['page'] : 1;
        $orderBy = isset($_GET['orderBy']) ? $_GET['orderBy'] : 'ASC';
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';

        View::render(
            'Candidate/Applied',
            $user,
            'Applied',
            isNeedCssJsFileForFilterData: true,
            data: $this->candidateRepository->findAllJobsWasApplied($user->email, $page, $orderBy, $keyword)
        );
    }
}
