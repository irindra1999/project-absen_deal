<?php
// App\Enums\UserRole.php (buat sendiri)
namespace App\Enums;

enum UserRole: string {
    case ADMIN = 'admin';
    case GURU = 'guru';
    case STAFF = 'staff';
}
