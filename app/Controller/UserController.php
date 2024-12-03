<?php

namespace ilhamrhmtkbr\App\Controller;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\Domain\User;
use ilhamrhmtkbr\App\Domain\UserAdvancePersonal;
use ilhamrhmtkbr\App\Exception\UploadImageException;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Facade\Request;
use ilhamrhmtkbr\App\Helper\BadgeWithCloseHelper;
use ilhamrhmtkbr\App\Repository\SessionRepository;
use ilhamrhmtkbr\App\Repository\UserRepository;
use ilhamrhmtkbr\App\Service\SessionService;
use ilhamrhmtkbr\App\Service\UserService;
use ilhamrhmtkbr\App\Tool\View;

class UserController
{
    private UserService $userService;
    private SessionService $sessionService;
    private UserRepository $userRepository;

    public function __construct()
    {
        $connection = Database::getConnection();
        $sessionRepository = new SessionRepository($connection);
        $this->userRepository = new UserRepository($connection);
        $this->sessionService = new SessionService($sessionRepository, $this->userRepository);
        $this->userService = new UserService($this->userRepository, $this->sessionService);
    }

    public function viewRegister()
    {
        View::render('User/Register', pageTitle: 'Register', isNeedSessionFlash: true);
    }

    public function postRegister(Request $request)
    {
        try {
            $this->userService->register($request);
            View::redirect('/user/login');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-register');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/register')->withSessionFlash($sessionFlash);
        }
    }

    public function viewLogin()
    {
        View::render('User/Login', pageTitle: 'Login', isNeedSessionFlash: true);
    }

    public function postLogin(Request $request)
    {
        try {
            $response = $this->userService->login($request);
            $this->sessionService->create($response->email);
            View::redirect('/user/dashboard');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-login');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/login')->withSessionFlash($sessionFlash);
        }
    }

    public function doLogout()
    {
        $this->sessionService->destroy();
        View::redirect('/user/login');
    }

    public function viewDashboard()
    {
        $user = $this->sessionService->current();
        View::render('User/Dashboard', $user, 'Dashboard', data: $this->userRepository->findUserLoginData($user), cssFile: 'User/Dashboard');
    }

    public function viewPersonal()
    {
        $user = $this->sessionService->current();
        $advancePersonal = new UserAdvancePersonal();
        $advancePersonal->user_id = $user->email;

        View::render(
            'User/Personal',
            $user,
            'Personal',
            true,
            true,
            isNeedJsScriptForInputImage: true,
            data: $this->userRepository->findOneAdvancedPersonal($advancePersonal)
        );
    }

    public function viewSkill()
    {
        $user = $this->sessionService->current();
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['order_by'] ?? null;
        $keyword = $_GET['keyword'] ?? null;

        View::render(
            'User/Skill',
            $user,
            'Skill',
            true,
            true,
            true,
            data: $this->userRepository->findAllAdvanceSkills($user->email, $page, $orderBy, $keyword)
        );
    }

    public function viewSocial()
    {
        $user = $this->sessionService->current();
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['order_by'] ?? null;
        $keyword = $_GET['keyword'] ?? null;

        View::render(
            'User/Social',
            $this->sessionService->current(),
            'Social',
            true,
            true,
            true,
            data: $this->userRepository->findAllAdvanceSocial($user->email, $page, $orderBy, $keyword)
        );
    }

    public function viewEducation()
    {
        $user = $this->sessionService->current();
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['order_by'] ?? null;
        $keyword = $_GET['keyword'] ?? null;
        $data = [
            'education' => $this->userRepository->findAllProfileEducation($user->email, $page, $orderBy, $keyword),
            'education-degree' => $this->userRepository->findAllProfileEducationDegree()
        ];

        View::render(
            'User/Education',
            $user,
            'Education',
            true,
            true,
            true,
            data: $data
        );
    }

    public function viewExperience()
    {
        $user = $this->sessionService->current();
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['order_by'] ?? null;
        $keyword = $_GET['keyword'] ?? null;
        View::render(
            'User/Experience',
            $user,
            'Experience',
            true,
            true,
            true,
            data: $this->userRepository->findAllProfileExperience($user->email, $page, $orderBy, $keyword)
        );
    }

    public function viewPortfolio()
    {
        $user = $this->sessionService->current();
        $page = $_GET['page'] ?? 1;
        $orderBy = $_GET['order_by'] ?? null;
        $keyword = $_GET['keyword'] ?? null;

        View::render(
            'User/Portfolio',
            $user,
            'Portfolio',
            true,
            true,
            true,
            true,
            data: $this->userRepository->findAllProfilePortfolio($user->email, $page, $orderBy, $keyword)
        );
    }

    public function postUpdateName(Request $request)
    {
        try {
            $this->userService->updateName($request);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update name', 'success-update-name');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/personal#update-name')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-name');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/personal#update-name')->withSessionFlash($sessionFlash);
        }
    }

    public function postUpdateEmail(Request $request)
    {
        try {
            $this->userService->updateEmail($request);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update email', 'success-update-email');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/personal#update-email')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-email');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/personal#update-email')->withSessionFlash($sessionFlash);
        }
    }

    public function postUpdatePassword(Request $request)
    {
        try {
            $this->userService->updatePassword($request);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update password', 'success-update-password');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/personal#update-password')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-password');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/personal#update-password')->withSessionFlash($sessionFlash);
        }
    }

    public function postAdvancePersonal(Request $request)
    {
        try {
            $this->userService->updateAdvancedPersonal($request);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update advance personal', 'success-update-advance-personal');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/personal#update-advance-personal')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-advance-personal');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/personal#update-advance-personal')->withSessionFlash($sessionFlash);
        }
    }

    public function postAdvanceSkill(Request $request)
    {
        try {
            $this->userService->updateOrCreateAdvanceSkill($request, $_POST['id'] != null);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update advance skill', 'success-update-advance-skill');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/skill')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-advance-skill');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/skill#form-update')->withSessionFlash($sessionFlash);
        }
    }

    public function deleteAdvanceSkill(Request $request)
    {
        try {
            $this->userService->deleteOneSkill($request->id);
            View::redirect('/user/advance/skill');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-delete-advance-skill');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/skill')->withSessionFlash($sessionFlash);
        }
    }

    public function postAdvanceSocial(Request $request)
    {
        try {
            $this->userService->updateOrCreateSocial($request, $_POST['id'] != null);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update advance social', 'success-update-advance-social');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/advance/social')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-advance-social');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/social#form-update')->withSessionFlash($sessionFlash);
        }
    }

    public function deleteAdvanceSocial(Request $request)
    {
        try {
            $this->userService->deleteOneSocial($request->id);
            View::redirect('/user/advance/social');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-delete-advance-social');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/advance/social')->withSessionFlash($sessionFlash);
        }
    }

    public function postProfileEducation(Request $request)
    {
        try {
            $this->userService->updateOrCreateEducation($request, $_POST['id'] != null);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update profile education', 'success-update-profile-education');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/profile/education')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-profile-education');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/education#form-update')->withSessionFlash($sessionFlash);
        }
    }

    public function deleteProfileEducation(Request $request)
    {
        try {
            $this->userService->deleteOneEducation($request->id);
            View::redirect('/user/profile/education');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-delete-profile-education');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/education')->withSessionFlash($sessionFlash);
        }
    }

    public function postProfileExperience(Request $request)
    {
        try {
            $this->userService->updateOrCreateExperience($request, $_POST['id'] != null);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update profile experience', 'success-update-profile-experience');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/profile/experience')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-profile-experience');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/experience#form-update')->withSessionFlash($sessionFlash);
        }
    }

    public function deleteProfileExperience(Request $request)
    {
        try {
            $this->userService->deleteOneExperience($request->id);
            View::redirect('/user/profile/experience');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-delete-profile-experience');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/experience')->withSessionFlash($sessionFlash);
        }
    }

    public function postProfilePortfolio(Request $request)
    {
        try {
            $this->userService->updateOrCreatePortfolio($request, $_POST['id'] != null);
            $successData = BadgeWithCloseHelper::setBadgeData('success', 'Success update profile portfolio', 'success-update-profile-portfolio');
            $sessionFlash = ['badge' => $successData];
            View::redirect('/user/profile/portfolio')->withSessionFlash($sessionFlash);
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-update-profile-portfolio');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/portfolio#form-update')->withSessionFlash($sessionFlash);
        }
    }

    public function deleteProfilePortfolio(Request $request)
    {
        try {
            $this->userService->deleteOnePortfolio($request->id, $request->image);
            View::redirect('/user/profile/portfolio');
        } catch (ValidationException $exception) {
            $errorData = BadgeWithCloseHelper::setBadgeData('danger', $exception->getErrors()['badge'] ?? null, 'error-delete-profile-portfolio');
            $sessionFlash = ['badge' => $errorData, 'errors' => $exception->getErrors()];
            View::redirect('/user/profile/portfolio')->withSessionFlash($sessionFlash);
        }
    }
}
