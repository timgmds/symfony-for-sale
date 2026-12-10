<?php

namespace App\Story;

use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

final class UserStory extends Story
{
    public function build(): void
    {
        $this->addState('admin', UserFactory::createOne([
            'email' => 'admin@example.com',
            'firstname' => 'Admin',
            'lastname' => 'Example',
            'roles' => ['ROLE_ADMIN'],
        ]));
        $this->addState('admin2', UserFactory::createOne([
            'email' => 'admin2@example.com',
            'firstname' => 'Admin2',
            'lastname' => 'Example',
            'roles' => ['ROLE_ADMIN'],
        ]));
        $this->addState('user', UserFactory::createOne([
            'email' => 'user@example.com',
            'firstname' => 'User',
            'lastname' => 'Example',
            'roles' => ['ROLE_USER'],
        ]));
        $this->addState('user2', UserFactory::createOne([
            'email' => 'user2@example.com',
            'firstname' => 'User2',
            'lastname' => 'Example',
            'roles' => ['ROLE_USER'],
        ]));

        $this->addToPool('users', UserFactory::createMany(10));
        $this->addToPool('unverified users', UserFactory::createMany(4, ['isVerified' => false]));
    }
}
