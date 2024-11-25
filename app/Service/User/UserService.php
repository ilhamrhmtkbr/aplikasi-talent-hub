<?php

namespace ilhamrhmtkbr\App\Service\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\Register\UserRegisterRequest;
use ilhamrhmtkbr\App\DTO\User\Register\UserRegisterResponse;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Repository\User\UserRepository;

class UserService
{

    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function register(UserRegisterRequest $request): UserRegisterResponse
    {
        $this->validateUserRegistrationRequest($request);

        try {
            Database::beginTransaction();
            $user = $this->userRepository->findByEmail($request->email);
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
}
