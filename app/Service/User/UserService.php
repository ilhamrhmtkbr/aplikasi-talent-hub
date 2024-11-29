<?php

namespace ilhamrhmtkbr\App\Service\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\UserRegisterRequest;
use ilhamrhmtkbr\App\DTO\User\UserRegisterResponse;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\DTO\User\UserLoginRequest;
use ilhamrhmtkbr\App\DTO\User\UserLoginResponse;
use ilhamrhmtkbr\App\DTO\User\UserPasswordUpdateRequest;
use ilhamrhmtkbr\App\DTO\User\UserPasswordUpdateResponse;
use ilhamrhmtkbr\App\DTO\User\UserProfileUpdateRequest;
use ilhamrhmtkbr\App\DTO\User\UserProfileUpdateResponse;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\UserRepository;

class UserService
{

    private UserRepository $userRepository;
    private SessionService $sessionService;

    public function __construct(UserRepository $userRepository, SessionService $sessionService)
    {
        $this->userRepository = $userRepository;
        $this->sessionService = $sessionService;
    }

    public function register(UserRegisterRequest $request): UserRegisterResponse
    {
        $this->validateUserRegistrationRequest($request);

        try {
            Database::beginTransaction();
            $user = $this->userRepository->findByParam($request->email);
            if ($user != null) {
                throw new ValidationException(['status' => 'User udah ada']);
            }

            $user = new User();
            $user->email = $request->email;
            $user->password = password_hash($request->password, PASSWORD_BCRYPT);

            $this->userRepository->create($user);

            $response = new UserRegisterResponse();
            $response->user = $user;
            Database::commitTransaction();

            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateUserRegistrationRequest(UserRegisterRequest $request)
    {
        $errors = [];

        if ($request->email == null || trim($request->email) == '') {
            $errors['email'] = 'Email tidak boleh kosong';
        }

        if ($request->password == null || trim($request->password) == '') {
            $errors['password'] = 'Password tidak boleh kosong';
        }

        if ($request->passwordConfirm == null || trim($request->passwordConfirm) == '') {
            $errors['passwordConfirm'] = 'Password Konfirmasi tidak boleh kosong';
        }

        if (
            !isset($errors['password']) &&
            !isset($errors['passwordConfirm']) &&
            $request->password !== $request->passwordConfirm
        ) {
            $errors['password'] = 'Password tidak sama';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function login(UserLoginRequest $request): UserLoginResponse
    {
        $this->validateUserLoginRequest($request);

        $user = $this->userRepository->findByParam($request->email);
        if ($user == null) {
            throw new ValidationException(['status' => 'User tidak ditemukan']);
        }

        if (password_verify($request->password, $user->password)) {
            $response = new UserLoginResponse();
            $response->user = $user;
            return $response;
        } else {
            throw new ValidationException(['status' => 'Email atau Password salah']);
        }
    }

    private function validateUserLoginRequest(UserLoginRequest $request): void
    {
        $errors = [];

        if ($request->email == null || trim($request->email) == '') {
            $errors['email'] = 'Email tidak boleh kosong';
        }

        if ($request->password == null || trim($request->password) == '') {
            $errors['password'] = 'Password tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function updateProfile(UserProfileUpdateRequest $request): UserProfileUpdateResponse
    {
        $this->validateUserProfileUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['status' => 'User is not found']);
            }

            $user->email = $request->email;
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new UserProfileUpdateResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateUserProfileUpdateRequest(UserProfileUpdateRequest $request): void
    {
        $errors = [];

        if ($request->email == null || trim($request->email) == '') {
            $errors['email'] = 'Email tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function updatePassword(UserPasswordUpdateRequest $request): UserPasswordUpdateResponse
    {
        $this->validateUserPasswordUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['status' => 'User is not found']);
            }

            if (!password_verify($request->oldPassword, $user->password)) {
                throw new ValidationException(['status' => 'Old password is wrong']);
            }

            $user->password = password_hash($request->newPassword, PASSWORD_BCRYPT);
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new UserPasswordUpdateResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateUserPasswordUpdateRequest(UserPasswordUpdateRequest $request)
    {
        $errors = [];

        if ($request->oldPassword == null || trim($request->oldPassword) == '') {
            $errors['oldPassword'] = 'New Password tidak boleh kosong';
        }

        if ($request->newPassword == null || trim($request->newPassword) == '') {
            $errors['newPassword'] = 'New Password tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
