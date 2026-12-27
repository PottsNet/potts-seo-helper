<?php
declare(strict_types=1);

require getenv('RUNNER_TEMP') . '/webtrees-release/webtrees/vendor/autoload.php';

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\Individual;

$module = require dirname(__DIR__) . '/module.php';

final class ReleaseIndividual extends Individual
{
    public function __construct(private bool $publicRecord, private bool $publicName, private bool $dead)
    {
    }
    public function canShow(int|null $access_level = null): bool
    {
        // Simulate a record visible to an administrator but not necessarily to a guest.
        return $access_level === Auth::PRIV_PRIVATE ? $this->publicRecord : true;
    }
    public function canShowName(int|null $access_level = null): bool
    {
        return $access_level === Auth::PRIV_PRIVATE ? $this->publicName : true;
    }
    public function isDead(): bool
    {
        return $this->dead;
    }
}

function check(bool $actual, bool $expected, string $message): void
{
    if ($actual !== $expected) {
        throw new RuntimeException($message);
    }
}
$privacy = new ReflectionMethod($module, 'isPublicDeceasedIndividual');
check($privacy->invoke($module, new ReleaseIndividual(false, false, true)), false, 'Reject manager-only deceased record');
check($privacy->invoke($module, new ReleaseIndividual(true, false, true)), false, 'Reject nonpublic name');
check($privacy->invoke($module, new ReleaseIndividual(true, true, false)), false, 'Reject living individual');
check($privacy->invoke($module, new ReleaseIndividual(true, true, true)), true, 'Allow public deceased record');

$_SERVER['HTTPS'] = 'on';
$_SERVER['HTTP_HOST'] = 'example.test';
$absolute = new ReflectionMethod($module, 'absoluteUrl');
check($absolute->invoke($module, '/tree/test/individual/I1/Example') === 'https://example.test/tree/test/individual/I1/Example', true, 'Preserve canonical path');
check($absolute->invoke($module, 'https://example.test/tree/test/individual/I1/Example') === 'https://example.test/tree/test/individual/I1/Example', true, 'Preserve absolute URL');

echo "SEO public-visibility and canonical URL checks passed\n";
