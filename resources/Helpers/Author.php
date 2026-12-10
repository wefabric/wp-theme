<?php

namespace Theme\Helpers;

use WP_Query;
use WP_User;

/**
 * Koppeling tussen auteurs (WordPress-gebruikers) en werknemers.
 *
 * Een auteur kan via het veld "Gekoppelde werknemer" op zijn profiel aan een
 * werknemer gekoppeld worden. De werknemerspagina is dan de auteurspagina.
 */
class Author
{
    /** @var array<int, array<int, int>> */
    protected static array $postIdsForEmployee = [];

    public static function employeeId(int $userId): ?int
    {
        $employeeId = (int) get_field('linked_employee', "user_{$userId}");

        if (! $employeeId) {
            return null;
        }

        if (get_post_status($employeeId) !== 'publish') {
            return null;
        }

        return $employeeId;
    }

    /**
     * De werknemerspagina van deze auteur, alleen als die publiek en
     * indexeerbaar is. Anders tonen we alleen de naam.
     */
    public static function url(int $userId): ?string
    {
        $employeeId = static::employeeId($userId);

        if (! $employeeId) {
            return null;
        }

        if (! EmployeeSchema::hasPublicProfilePage($employeeId)) {
            return null;
        }

        return get_permalink($employeeId) ?: null;
    }

    /** @return array<int, int> */
    public static function userIdsForEmployee(int $employeeId): array
    {
        $userIds = get_users([
            'meta_key' => 'linked_employee',
            'meta_value' => $employeeId,
            'fields' => 'ID',
        ]);

        return array_map('intval', $userIds);
    }

    /** @return array<int, int> */
    public static function postIdsForEmployee(int $employeeId): array
    {
        if (isset(static::$postIdsForEmployee[$employeeId])) {
            return static::$postIdsForEmployee[$employeeId];
        }

        $userIds = static::userIdsForEmployee($employeeId);

        if (empty($userIds)) {
            return static::$postIdsForEmployee[$employeeId] = [];
        }

        $query = new WP_Query([
            'post_type' => 'post',
            'post_status' => 'publish',
            'author__in' => $userIds,
            'posts_per_page' => (int) apply_filters('theme/author/max_posts', -1, $employeeId),
            'no_found_rows' => true,
            'fields' => 'ids',
        ]);

        return static::$postIdsForEmployee[$employeeId] = array_map('intval', $query->posts);
    }

    /**
     * Staat er al een zichtbaar nieuwsblok "Toon nieuwsberichten van deze
     * werknemer" op de pagina, ook genest in bijvoorbeeld kolommen?
     */
    public static function hasAuthorNewsBlock(int $postId): bool
    {
        return static::containsAuthorNewsBlock(parse_blocks((string) get_post_field('post_content', $postId)));
    }

    /** @param array<int, array<string, mixed>> $parsedBlocks */
    protected static function containsAuthorNewsBlock(array $parsedBlocks): bool
    {
        foreach ($parsedBlocks as $parsedBlock) {
            if (! empty($parsedBlock['attrs']['data']['hide_block'])) {
                continue;
            }

            if (($parsedBlock['attrs']['data']['display_type'] ?? null) === 'show_author') {
                return true;
            }

            if (static::containsAuthorNewsBlock($parsedBlock['innerBlocks'] ?? [])) {
                return true;
            }
        }

        return false;
    }

    public static function defaultAuthorId(): ?int
    {
        $userId = (int) get_field('default_author', 'option');

        if (! $userId) {
            return null;
        }

        $user = get_userdata($userId);

        if (! $user) {
            return null;
        }

        if (static::isWefabricUser($user)) {
            return null;
        }

        return $userId;
    }

    /**
     * Accounts van Wefabric zelf. Berichten die zij plaatsen krijgen de
     * standaard auteur, en hun naam wordt nooit als auteur getoond.
     */
    public static function isWefabricUser(WP_User $user): bool
    {
        $isWefabricUser = str_ends_with(strtolower($user->user_email), '@wefabric.nl');

        return (bool) apply_filters('theme/author/is_wefabric_user', $isWefabricUser, $user);
    }

    public static function isWefabricUserId(int $userId): bool
    {
        $user = get_userdata($userId);

        if (! $user) {
            return false;
        }

        return static::isWefabricUser($user);
    }

    public static function shouldShow(int $userId): bool
    {
        if (! get_userdata($userId)) {
            return false;
        }

        return ! static::isWefabricUserId($userId);
    }

    /**
     * Pas de auteur in het Rank Math-schema van een bericht aan. Een gekoppelde
     * auteur wordt de Person van de werknemerspagina (zelfde @id), een
     * Wefabric-account wordt vervangen door de organisatie.
     *
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    public static function filterSchema(array $data, int $userId): array
    {
        $rankMathAuthorId = $data['ProfilePage']['@id'] ?? null;

        if (! $rankMathAuthorId) {
            return $data;
        }

        $employeeUrl = static::url($userId);

        if ($employeeUrl) {
            $person = EmployeeSchema::person(static::employeeId($userId), $employeeUrl);

            // Gravatar, bio en sameAs van de gebruiker horen niet bij de werknemer.
            if (isset($data['ProfilePage']['worksFor'])) {
                $person['worksFor'] = $data['ProfilePage']['worksFor'];
            }

            $data['ProfilePage'] = $person;

            return static::replaceSchemaAuthor($data, $rankMathAuthorId, [
                '@id' => $person['@id'],
                'name' => $person['name'],
            ]);
        }

        if (static::shouldShow($userId)) {
            return $data;
        }

        unset($data['ProfilePage']);

        $publisherId = $data['publisher']['@id'] ?? null;

        return static::replaceSchemaAuthor($data, $rankMathAuthorId, $publisherId ? ['@id' => $publisherId] : null);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string>|null $author
     *
     * @return array<string, mixed>
     */
    protected static function replaceSchemaAuthor(array $data, string $rankMathAuthorId, ?array $author): array
    {
        foreach ($data as $key => $entity) {
            if (! is_array($entity)) {
                continue;
            }

            if (($entity['author']['@id'] ?? null) !== $rankMathAuthorId) {
                continue;
            }

            if ($author) {
                $data[$key]['author'] = $author;

                continue;
            }

            unset($data[$key]['author']);
        }

        return $data;
    }

    /**
     * Berichten die nog op naam van een Wefabric-account staan.
     *
     * @return array<int, int>
     */
    public static function wefabricPostIds(): array
    {
        $wefabricUserIds = array_map(
            fn (WP_User $user) => $user->ID,
            array_filter(get_users(), fn (WP_User $user) => static::isWefabricUser($user)),
        );

        if (empty($wefabricUserIds)) {
            return [];
        }

        $query = new WP_Query([
            'post_type' => 'post',
            'post_status' => 'any',
            'author__in' => array_values($wefabricUserIds),
            'posts_per_page' => -1,
            'fields' => 'ids',
        ]);

        return array_map('intval', $query->posts);
    }
}
