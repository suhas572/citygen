<?php

namespace App\Enums;

enum GovOfficerRole: string
{
    case Officer = 'officer';
    case Supervisor = 'supervisor';
    case DepartmentAdmin = 'department_admin';
}
