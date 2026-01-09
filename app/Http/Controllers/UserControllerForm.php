<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserControllerForm 
{
    function submit(Request $req){

    // validation  here instead of semicoln we use , 
        $req->validate([
            'fname'=>'required| min:10 | max:11|Uppercase',
            'mname'=>'required|Uppercase',
            'lname'=>'required|Uppercase',
            'dob'=>'required|Uppercase',
            'gender'=>'required|Uppercase',
            'email'=>'required|email|',
            'gender'=>'required|Uppercase',
            'password'=>'required|min6|Uppercase',
            'phone_no'=>'required|Uppercase',
            'country'=>'required|Uppercase',
            't_c'=>'required|Uppercase',


        ],[
            // its whatever message you need to show to user
            'fname.required'=>'Please write your first name ',
            'fname.uppercase'=>'FIRST NAME  should be in uppercase',

            'mname.required'=>'Please write your middle  name ',
            'mname.uppercase'=>'MIDDLE NAME  should be in uppercase',

            'lname.required'=>'Please write your last name ',
            'lname.uppercase'=>'LAST NAME  should be in uppercase',

            'dob.required'=>'Please write your date of birth  ',

            'gender.required'=>'Please write your gender ',
            'gender.uppercase'=>' GENDER  should be in uppercase',

            'password.required'=>'Please write your password ',
            'password.uppercase'=>' PASSWORD  should be in uppercase',

            'phone_no.required'=>'Please write your phone no  ',
            'phone_no.uppercase'=>' PHONE NUMBER  should be in uppercase',

            'country.required'=>'Please write country name ',
            'country.uppercase'=>' COUNTRY  should be in uppercase',

            't_c.required'=>'Please  tick the condition checkbox ',

        ]);

    // 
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
