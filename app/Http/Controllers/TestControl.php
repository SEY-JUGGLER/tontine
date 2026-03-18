<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestControl extends Controller
{
    public function index(){
        $tontines=[
            [
                "nom"=> " D2a",
                "cotisation"=>0,
                "Datedbut"=> Date('05/09/2025'),
                "nbPerson"=>40,
                'montanTotal'=>1000,
            ],
            [
                "nom"=> "Srt",
                "cotisation"=>1020,
                "Datedbut"=> Date('05/08/2025'),
                "nbPerson"=>40,
                'montanTotal'=>2000,
            ],
                [
                "nom" => "Mpci",
                "cotisation"=>5,
                "Datedbut"=> Date('05/08/2025'),
                "nbPerson"=>40,
                'montanTotal'=>500,
            ],
                [
                "nom"=> "IJ",
                "cotisation"=>50,
                "Datedbut"=> Date('05/08/2025'),
                "nbPerson"=>40,
                'montanTotal'=>1000,
            ],
                [
                "nom"=> "SDD",
                "cotisation"=>300,
                "Datedbut"=> Date('05/08/2025'),
                "nbPerson"=>40,
                'montanTotal'=>10500,
            ],
        ];
       $title= "Liste des tontines ";

       //definir les variables avec compact
       return view("/admin.pages.tontine.index",compact("tontines","title"));
    }
}
