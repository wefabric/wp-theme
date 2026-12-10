<?php

/*
|--------------------------------------------------------------------------
| wp theme-authors: bestaande berichten aan de standaard auteur koppelen
|--------------------------------------------------------------------------
|
| Nieuwe berichten krijgen automatisch de standaard auteur. Dit commando
| zet ook de berichten die nog op naam van een Wefabric-account staan om.
|
*/

use Theme\Helpers\Author;

if (!defined('WP_CLI') || !WP_CLI) {
    return;
}

class ThemeAuthorsCommand
{
    /**
     * Zet berichten van Wefabric-accounts op naam van de standaard auteur.
     *
     * ## OPTIONS
     *
     * [--dry-run]
     * : Toon alleen welke berichten omgezet zouden worden.
     *
     * ## EXAMPLES
     *
     *     wp theme-authors assign-default --dry-run
     *     wp theme-authors assign-default
     *
     * @subcommand assign-default
     */
    public function assignDefault(array $args, array $assocArgs): void
    {
        global $wpdb;

        $dryRun = (bool) WP_CLI\Utils\get_flag_value($assocArgs, 'dry-run', false);
        $defaultAuthorId = Author::defaultAuthorId();

        if (!$defaultAuthorId) {
            WP_CLI::error('Er is geen standaard auteur ingesteld (Site-instellingen > Auteurs).');
        }

        $defaultAuthor = get_userdata($defaultAuthorId);
        $postIds = Author::wefabricPostIds();

        if (empty($postIds)) {
            WP_CLI::success('Geen berichten op naam van een Wefabric-account.');

            return;
        }

        foreach ($postIds as $postId) {
            WP_CLI::log("Bericht {$postId} ({$this->postLabel($postId)}) naar {$defaultAuthor->display_name}...");

            if ($dryRun) {
                continue;
            }

            // Direct in de database, zodat de wijzigingsdatum van het bericht niet verandert.
            $wpdb->update($wpdb->posts, ['post_author' => $defaultAuthorId], ['ID' => $postId]);
            clean_post_cache($postId);
        }

        $count = count($postIds);

        if (!$dryRun && function_exists('rocket_clean_domain')) {
            WP_CLI::log('WP Rocket-cache legen...');
            rocket_clean_domain();
        }

        $dryRun
            ? WP_CLI::success("{$count} berichten zouden worden omgezet (dry run).")
            : WP_CLI::success("{$count} berichten omgezet naar {$defaultAuthor->display_name}.");
    }

    protected function postLabel(int $postId): string
    {
        return get_post_status($postId) . ': ' . html_entity_decode(get_the_title($postId), ENT_QUOTES);
    }
}

WP_CLI::add_command('theme-authors', ThemeAuthorsCommand::class);
