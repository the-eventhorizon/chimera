<?php

namespace App\Redshift;

class Redshift
{
    public static function backend(): void
    {
        require base_path('routes/redshift/auth.php');
        require base_path('routes/redshift/element.php');
        require base_path('routes/redshift/home.php');
        require base_path('routes/redshift/page.php');
        require base_path('routes/redshift/setting.php');
        require base_path('routes/redshift/template.php');
        require base_path('routes/redshift/user.php');
        require base_path('routes/redshift/theme.php');
    }

    public static function frontend(): void
    {
        require base_path('routes/redshift/frontend.php');
    }
}
