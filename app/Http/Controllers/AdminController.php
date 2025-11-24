<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Enseignant;



use Illuminate\Http\Request;

class AdminController extends Controller
{
    //login
    function login(){
        return view('login');
    }

    //check login
    function check_login(Request $request){
        if($request->role == "admin"){
        $admin=Admin::where(['username'=>$request->username,'password'=>sha1($request->password),'role'=>$request->role])->count();
        //créer un tableau associatif où la clé est 'username' et la valeur est la valeur du champ username du formulaire envoyé 
        if($admin>0){
            $DATA=Admin::where(['username'=>$request->username,'password'=>sha1($request->password),'role'=>$request->role])->get();
            //get() est ensuite utilisée pour récupérer toutes les lignes correspondantes à cette condition 
            session(['admin'=>true,'DATA'=>$DATA]);
            //stocke les données de l'administrateur récupérées dans la variable $adminData dans la session de l'application. 
            return redirect('admin');
          }else{
              return redirect('admin/login')->with('msg','INCORRECT USERNAME OR PASSWORD OR ROLE!');
          }
        }
      if($request->role == "enseignant"){
       //  dd($request->role );
         $enseignant=Enseignant::where(['nom'=>$request->username,'password'=>sha1($request->password),'role'=>$request->role])->count();
         //dd($enseignant);
         //créer un tableau associatif où la clé est 'username' et la valeur est la valeur du champ username du formulaire envoyé 
         if($enseignant>0){
             $DATA=Enseignant::where(['nom'=>$request->username,'password'=>sha1($request->password),'role'=>$request->role])->get();
             //get() est ensuite utilisée pour récupérer toutes les lignes correspondantes à cette condition 
             session(['DATA'=>$DATA]);
             //dd($enseignantData);
             //stocke les données de l'administrateur récupérées dans la variable $adminData dans la session de l'application. 
             return redirect('admin');
         }else{
             return redirect('admin/login')->with('msg','INCORRECT USERNAME  OR PASSWORD OR ROLE!');
         }
      
      
      }
      }
    
    //logout
    function logout(){
        session()->forget(['admin','DATA']);
        return redirect('admin/login');
    }

    function dashboard(){
       
        return view('dashboard');
    }
}