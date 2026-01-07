<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserControllerForm
{
    function submit(Request $req){

   
        echo "$req->fname";
        echo "<br>";
        
        echo "$req->mname";
        echo "<br>";

        echo "$req->lname";
        echo "<br>";

        echo "$req->dob";
        echo "<br>";

        echo "$req->gender";
        echo "<br>";

        echo "$req->email";
        echo "<br>";

        echo "$req->password";
        echo "<br>";

        echo "$req->phone_no";
        echo "<br>";

        echo "$req->country";
        echo "<br>";

        echo "$req->t_c";

    }
}
