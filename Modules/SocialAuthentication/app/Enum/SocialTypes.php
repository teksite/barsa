<?php

namespace Modules\SocialAuthentication\Enum;

enum SocialTypes: string
{
    case google = "google";
    case linkedin = "linkedin";
    case github = "github";
    case gitlab = "gitlab";
    case facebook = "facebook";
    case twitter = "twitter";
}
