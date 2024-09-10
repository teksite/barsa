<?php

namespace Modules\Main\Sitemap\Profiles;

use Spatie\Crawler\CrawlProfiles\CrawlProfile;
use Psr\Http\Message\UriInterface;
class SiteProfile  extends CrawlProfile
{

    public function shouldCrawl(UriInterface $url): bool
    {

        return true;

    }
}
