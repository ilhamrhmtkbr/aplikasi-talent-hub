<?php

namespace ilhamrhmtkbr\App\Service\User;

use ilhamrhmtkbr\App\Config\Database;
use ilhamrhmtkbr\App\DTO\User\RegisterRequest;
use ilhamrhmtkbr\App\Domain\User\User;
use ilhamrhmtkbr\App\DTO\User\GeneralUserResponse;
use ilhamrhmtkbr\App\DTO\User\LoginRequest;
use ilhamrhmtkbr\App\DTO\User\UpdateImageRequest;
use ilhamrhmtkbr\App\DTO\User\UpdateProfileRequest;
use ilhamrhmtkbr\App\DTO\User\UpdatePasswordRequest;
use ilhamrhmtkbr\App\DTO\User\UpdatePhoneRequest;
use ilhamrhmtkbr\App\Exception\UploadImageException;
use ilhamrhmtkbr\App\Exception\ValidationException;
use ilhamrhmtkbr\App\Helper\ImageHelper;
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

    public function register(RegisterRequest $request): GeneralUserResponse
    {
        $this->validateUserRegistrationRequest($request);

        try {
            Database::beginTransaction();
            $user = $this->userRepository->findByParam($request->email);
            if ($user != null) {
                throw new ValidationException(['badge' => 'User udah ada']);
            }

            $user = new User();
            $user->email = $request->email;
            $user->password = password_hash($request->password, PASSWORD_BCRYPT);

            $this->userRepository->create($user);

            $response = new GeneralUserResponse();
            $response->user = $user;
            Database::commitTransaction();

            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateUserRegistrationRequest(RegisterRequest $request)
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

    public function login(LoginRequest $request): GeneralUserResponse
    {
        $this->validateLoginRequest($request);

        $user = $this->userRepository->findByParam($request->email);
        if ($user == null) {
            throw new ValidationException(['badge' => 'Email atau Password salah']);
        }

        if (password_verify($request->password, $user->password)) {
            $response = new GeneralUserResponse();
            $response->user = $user;
            return $response;
        } else {
            throw new ValidationException(['badge' => 'Email atau Password salah']);
        }
    }

    private function validateLoginRequest(LoginRequest $request): void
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

    public function updateImage(UpdateImageRequest $request): ?GeneralUserResponse
    {
        $this->validateImageUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['badge' => 'User is not found']);
            }

            $oldImage = $user->image;
            $user->image = ImageHelper::uploadCompressedImage($request->file, 'User', 15, true, $oldImage);

            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new GeneralUserResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateImageUpdateRequest(UpdateImageRequest $request)
    {
        if (!isset($request->file['tmp_name']) || $request->file['error'] !== UPLOAD_ERR_OK) {
            throw new UploadImageException(['image' => 'No file uploaded or upload error occurred.']);
        }

        $allowedMimeTypes = ['image/jpeg', 'image/png'];
        if (!in_array($request->file['type'], $allowedMimeTypes)) {
            throw new UploadImageException(['image' => 'Only JPEG and PNG images are allowed.']);
        }
    }

    public function updateEmail(UpdateProfileRequest $request): GeneralUserResponse
    {
        $this->validateEmailUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['badge' => 'User is not found']);
            }

            $user->email = $request->email;
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new GeneralUserResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validateEmailUpdateRequest(UpdateProfileRequest $request): void
    {
        $errors = [];

        if ($request->email == null || trim($request->email) == '') {
            $errors['email'] = 'Email tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function updatePassword(UpdatePasswordRequest $request): GeneralUserResponse
    {
        $this->validatePasswordUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['badge' => 'User is not found']);
            }

            if (!password_verify($request->oldPassword, $user->password)) {
                throw new ValidationException(['badge' => 'Old password is wrong']);
            }

            $user->password = password_hash($request->newPassword, PASSWORD_BCRYPT);
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new GeneralUserResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validatePasswordUpdateRequest(UpdatePasswordRequest $request)
    {
        $errors = [];

        if ($request->oldPassword == null || trim($request->oldPassword) == '') {
            $errors['oldPassword'] = 'Old Password tidak boleh kosong';
        }

        if ($request->newPassword == null || trim($request->newPassword) == '') {
            $errors['newPassword'] = 'New Password tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }

    public function updatePhone(UpdatePhoneRequest $request): GeneralUserResponse
    {
        $this->validatePhoneUpdateRequest($request);

        try {
            Database::beginTransaction();

            $currentUser = $this->sessionService->current();
            $user = $this->userRepository->findByParam($currentUser->id, 'id');

            if ($user == null) {
                throw new ValidationException(['badge' => 'User is not found']);
            }

            $user->phone = $request->phone;
            $this->userRepository->update($user);

            Database::commitTransaction();

            $response = new GeneralUserResponse();
            $response->user = $user;
            return $response;
        } catch (\Exception $exception) {
            Database::rollbackTransaction();
            throw $exception;
        }
    }

    private function validatePhoneUpdateRequest(UpdatePhoneRequest $request)
    {
        $errors = [];

        if ($request->phone == null || trim($request->phone) == '') {
            $errors['phone'] = 'Phone Number tidak boleh kosong';
        }

        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}
