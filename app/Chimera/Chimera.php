<?php

namespace App\Chimera;

class Chimera
{
    public static function backend(): void
    {
        require base_path('routes/chimera/auth.php');
        require base_path('routes/chimera/element.php');
        require base_path('routes/chimera/home.php');
        require base_path('routes/chimera/page.php');
        require base_path('routes/chimera/setting.php');
        require base_path('routes/chimera/template.php');
        require base_path('routes/chimera/user.php');
        require base_path('routes/chimera/theme.php');
    }

    public static function frontend(): void
    {
        require base_path('routes/chimera/frontend.php');
    }
}
