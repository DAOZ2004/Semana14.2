<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NuevoController extends Controller
{
    public function index(){

       /*Crear tres variables,
          una que guarde su nombre, otra
          que guarde su fecha de nacimiento
          y una tercera que sea un arreglo con 
          el nombre de sus comidas favoritas
       */
       $nombre = "Daniel";

       $fechaNacimiento = "2004-12-03";

       $comidasFavoritas = ["Pizza", "Pupusas", "Pollo"];

       return view('DAOZ', compact('nombre', 'fechaNacimiento', 'comidasFavoritas'));

       
    }

    public function catalogo(){

        $cereales = [['id'=>1, 'nombre'=>'zucaritas','precio'=>'2.50'],
        ['id'=>2,'nombre'=>'choco crispis', 'precio'=>'2.70']];

        /*
        creo otro arreglo asociativo con 5 elementos y tres campos con el id incluido
        */

        $SuperSentai = [['id'=>1, 'nombre'=>'Shinkenger','numeroSerie'=>'33'],
        ['id'=>2, 'nombre'=>'Goseiger','numeroSerie'=>'34'],
        ['id'=>3, 'nombre'=>'Gokaiger','numeroSerie'=>'35'],
        ['id'=>4, 'nombre'=>'Go-busters','numeroSerie'=>'36'],
        ['id'=>5, 'nombre'=>'Kyoryuger','numeroSerie'=>'37'],
        ];

        return view ('cereales', compact('cereales', 'SuperSentai'));
    }


}
