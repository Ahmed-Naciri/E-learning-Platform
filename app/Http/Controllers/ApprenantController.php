<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Apprenant;
use App\Models\formation;
use Illuminate\Support\Facades\Session;

class ApprenantController extends Controller
{
  /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $formations=Formation::all();
        $data=Apprenant::all(); //Apprenant c'est le model
        return view('apprenant.index',['data'=>$data,'formations'=>$formations]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $formation=formation::all();
        return view('apprenant.create',['formation'=> $formation]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data=new Apprenant;
        $data->nom=$request->nom;
        $data->email=$request->email;
        $data->password=sha1($request->password);
        $data->mobile=$request->mobile;
     // $data->formation_id=$request->rt_id;
        $data->save();
        
        $ref=$request->ref;
        if($ref=='front'){
            //dd("front");
            return redirect('register')->with('success','Data has been saved');
        }else{
          return redirect('admin/apprenant/create')->with('succès','un nouveau apprenant est ajouté');

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $data=Apprenant::find($id);   
        return view('apprenant.show',['data'=>$data]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $formations=Formation::all();
        $data=Apprenant::find($id);   
        return view('apprenant.edit',['data'=>$data,'formations'=>$formations]);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data= Apprenant::find( $id);
        $data->nom=$request->nom;
        $data->email=$request->email;
        $data->password=sha1($request->password);//ou 'bcrypt' pour hasher les mots de passe 
        $data->mobile=$request->mobile;
        $data->save();
        
        return redirect('admin/apprenant/'.$id.'/edit')->with('succès', 'Les données ont été mises à jour');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Apprenant::where('id',$id)->delete();
        return redirect('admin/apprenant')->with('succès', 'Les données ont été supprimées');
    }


    
  //login
  function login(){
      return view('frontlogin');
  }
  
  public function apprenant_login(Request $request)
  {
      $email = $request->email;
      $pwd = sha1($request->password); // Utiliser bcrypt pour un meilleur hashage

      $apprenant = Apprenant::where(['email' => $email, 'password' => $pwd])->first();

      if ($apprenant) {
          Session::put('apprenantlogin', true);
          Session::put('apprenantId', $apprenant->id); // Stocke l'ID de l'apprenant
          Session::put('apprenantNom', $apprenant->nom); // Stocke le nom de l'apprenant

          return redirect('home');
      } else {
          return redirect('login')->with('error', 'Email ou mot de passe invalide !');
      }
  }

  // Déconnexion de l'apprenant
  public function logout()
  {
      Session::forget(['apprenantlogin', 'apprenantId', 'apprenantNom']);
      return redirect('login');
  }

//Register
function register(){
    return View('register');
}

}
