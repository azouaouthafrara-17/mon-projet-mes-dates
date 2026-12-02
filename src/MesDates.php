<?php

namespace App;

class UPJVMesDates
{
    public function demain(): string
    {
        $dateDemain = new \DateTime('tomorrow');

        $resultat = [
            'demain' => $dateDemain->format('d-m-Y')
        ];

        return json_encode($resultat);
    }
}
