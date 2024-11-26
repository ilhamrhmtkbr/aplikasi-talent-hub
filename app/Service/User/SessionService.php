<?php

namespace ilhamrhmtkbr\App\Service\User;

use ilhamrhmtkbr\App\Domain\User\Session;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Repository\User\SessionRepository;
use ilhamrhmtkbr\App\Repository\User\UserRepository;

class SessionService
{
    public static string $COOKIE_NAME = "X-IOGM-TALENT-HUB";

    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    public function __construct(SessionRepository $sessionRepository, UserRepository $userRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->userRepository = $userRepository;
    }

    public function create(int $userId): Session
    {
        $session = new Session();
        $session->id = uniqid();
        $session->user_id = $userId;

        $this->sessionRepository->create($session);

        setcookie(self::$COOKIE_NAME, $session->id, time() + (60 * 60 * 24), "/");

        return $session;
    }

    public function destroy()
    {
        $sessionId = $COOKIE_NAME[self::$COOKIE_NAME] ?? '';
        $this->sessionRepository->deleteById($sessionId);

        setcookie(self::$COOKIE_NAME, '', 1, "/");
    }

    public function current(): ?User
    {
        $sessionId = $COOKIE_NAME[self::$COOKIE_NAME] ?? '';

        $session = $this->sessionRepository->findById($sessionId);
        if ($session == null) {
            return null;
        }

        return $this->userRepository->findByParam($session->user_id, 'id');
    }
}
