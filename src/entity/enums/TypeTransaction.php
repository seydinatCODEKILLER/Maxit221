<?php

namespace App\Enum;

enum TypeTransaction:string {
    case PAYEMENT='paiement';
    case DEPOT='transfert_depot';
    case RETRAIT='transfert_retrait';}