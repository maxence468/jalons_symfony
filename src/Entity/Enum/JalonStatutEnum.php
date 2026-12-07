<?php

namespace App\Entity\Enum;

enum JalonStatutEnum: string {
    case A_FAIRE = 'A faire';
    case EN_COURS = 'En cours';
    case TERMINE = 'Terminé';
}
