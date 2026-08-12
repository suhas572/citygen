<?php

namespace App\Enums;

enum ReportAssignmentAction: string
{
    case Assigned = 'assigned';
    case Reassigned = 'reassigned';
    case OfficerAssigned = 'officer_assigned';
    case Completed = 'completed';
}
