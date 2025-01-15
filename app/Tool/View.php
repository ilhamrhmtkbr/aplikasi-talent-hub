<?php

namespace ilhamrhmtkbr\App\Tool;

use ilhamrhmtkbr\App\Domain\User;
use ilhamrhmtkbr\App\Helper\RoleHelper;
use ilhamrhmtkbr\App\Helper\FormSessionHelper;

class View
{
    public static function render(
        string $view = 'HomepageApp',
        User $user = null,
        string $pageTitle = 'Talent Hub',
        bool $isNeedSessionFlash = false,
        bool $isNeedCssFileForDefaultForm = false,
        bool $isNeedCssJsFileForFilterData = false,
        bool $isNeedJsScriptForInputImage = false,
        mixed $data = null,
        string $cssFile = null
    ) {
        if ($user) {
            RoleHelper::initialize();
            $roleName = RoleHelper::getRoleName($user);
        }

        if ($isNeedSessionFlash) {
            $session = FormSessionHelper::getSessionData();
        }

        FormSessionHelper::destroySessionData();

        require __DIR__ . '/../View/Components/header.php';
        require __DIR__ . '/../View/Pages/' . $view . '.php';
        require __DIR__ . '/../View/Components/footer.php';
    }

    public static function redirect(string $location): self
    {
        header('Location: ' . $location);
        return new self();
    }

    public static function withSessionFlash(array $data): self
    {
        if (isset($data['badge'])) {
            if ($data['badge'] == null) {
                unset($data['badge']);
            }
        }

        if (isset($data['float'])) {
            if ($data['float'] == null) {
                unset($data['float']);
            }
        }

        if (isset($data['errors'])) {
            if (array_key_exists('badge', $data['errors']) || array_key_exists('float', $data['errors'])) {
                unset($data['errors']);
            }
        }

        FormSessionHelper::setSessionData($data);
        return new self();
    }
}
