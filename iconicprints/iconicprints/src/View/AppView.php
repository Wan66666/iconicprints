<?php
declare(strict_types=1);

namespace App\View;

use Cake\View\View;

/**
 * Application View
 *
 * Your application's default view class.
 *
 * @property \Authentication\View\Helper\IdentityHelper $Identity
 * @property \ContentBlocks\View\Helper\ContentBlockHelper $ContentBlock
 */
class AppView extends View
{
    /**
     * Initialization hook method.
     *
     * This method loads all the helpers your app’s templates will use.
     */
    public function initialize(): void
    {
        parent::initialize();

        // ✅ Standard CakePHP helpers
        $this->loadHelper('Form');
        $this->loadHelper('Html');
        $this->loadHelper('Flash');

        // ✅ Authentication Identity Helper (for isLoggedIn(), get(), etc.)
        $this->loadHelper('Authentication.Identity');

        // ✅ ContentBlocks Helper for dynamic CMS-style content
        $this->loadHelper('ContentBlocks.ContentBlock');
    }
}

