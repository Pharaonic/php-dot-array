<?php

declare(strict_types=1);

/**
 * Two people, used by the basic, ArrayAccess and helper tests.
 *
 * @return list<array{first_name: string, last_name: string}>
 */
function people(): array
{
    return [
        ['first_name' => 'Moamen', 'last_name' => 'Eltouny'],
        ['first_name' => 'Menna', 'last_name' => 'Elhendy'],
    ];
}

/**
 * Users whose second element lacks an email.
 *
 * @return array<string, mixed>
 */
function wildcardUsers(): array
{
    return [
        'users' => [
            ['name' => 'Ahmed', 'email' => 'ahmed@example.com', 'profile' => ['age' => 30]],
            ['name' => 'Sara', 'profile' => ['age' => 25]],
        ],
    ];
}

/**
 * Groups of users, for nested wildcards.
 *
 * @return array<string, mixed>
 */
function wildcardGroups(): array
{
    return [
        'groups' => [
            ['users' => [['name' => 'A'], ['name' => 'B']]],
            ['users' => [['name' => 'C']]],
        ],
    ];
}
