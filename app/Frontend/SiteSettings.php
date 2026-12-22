<?php

declare(strict_types=1);

namespace App\Frontend;

/**
 * Uchovava verejnou identitu webu
 */
final class SiteSettings
{
    public const string NAME = 'Lemonade Framework';
    public const string AUTHOR = 'Jan Mudrák';
    public const string AUTHOR_NICKNAME = 'Johnny X. Lemonade';
    public const string AUTHOR_EMAIL = 'honzamudrak@gmail.com';
    public const string GITHUB = 'https://github.com/johnnyxlemonade';
    public const string GITHUB_REPOSITORY = self::GITHUB . '/framework';
    public const string PACKAGIST = 'https://packagist.org/users/johnnyxlemonade/';
    public const string PIXELEAF = 'https://pixeleafjs.lemonadeframework.cz/';
    public const string API_REFERENCE = 'https://docs.lemonadeframework.cz/';
    public const string GOOGLE_SITE_VERIFICATION = '1nxwzRoUQG153W1JByyI4GsKNmF1GFvgOScIXGyKHww';
    public const string COLOR = '#2348f7';
}
