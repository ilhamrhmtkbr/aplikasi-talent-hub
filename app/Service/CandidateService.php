<?php

namespace ilhamrhmtkbr\App\Service;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\Candidates;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Facade\Request;
use ilhamrhmtkbr\App\Repository\CandidateRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;

class CandidateService
{
    private CandidateRepository $candidateRepository;
    private UserRepository $userRepository;
    private SessionService $sessionService;

    public function __construct(UserRepository $userRepository, SessionService $sessionService)
    {
        $connection = Database::getConnection();
        $this->candidateRepository = new CandidateRepository($connection);
        $this->userRepository = $userRepository;
        $this->sessionService = $sessionService;
    }

    public function createJobApply(Request $request)
    {
        $user = $this->sessionService->current();

        $isCompleteProfile = true;
        $userProfileData = $this->userRepository->findUserLoginData($user);
        foreach ($userProfileData as $data) {
            if (empty($data)) {
                $isCompleteProfile = false;
            }
        }

        if ($isCompleteProfile) {
            $candidate = new Candidates();
            $candidate->user_id = $user->email;
            $candidate->job_id = $request->id;

            $isThereAnyJobApply = $this->candidateRepository->isThereAnyJobApplied($candidate);
            if (!$isThereAnyJobApply) {
                $this->candidateRepository->saveJobApply($candidate);
            } else {
                throw new ValidationException(['float' => 'Job udah di apply']);
            }
        } else {
            throw new ValidationException(['float' => 'Mohon lengkapi profile']);
        }
    }
}
