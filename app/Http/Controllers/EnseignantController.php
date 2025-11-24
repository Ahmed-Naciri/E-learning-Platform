<?php
//quand on utilise ressource on entree a les actions : *index --->par default  /  create--->par son chemin /  store----> par la requete de formulaire et les autres par id
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Enseignant;


class EnseignantController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Enseignant::all();//all():récupère tous les enregistrements de la table de base de données correspondante au modèle Enseignant.
        return view('enseignant.index',['data'=>$data]);//La variable $data contient les enregistrements récupérés du modèle 'Enseignant'
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function create()
   {
       return view('enseignant.create');
   }

  //  /**
  //   * Store a newly created resource in storage.
  //   *
  //   * @param  \Illuminate\Http\Request  $request
  //   * @return \Illuminate\Http\Response
  //   */
   public function store(Request $request)//Request contient les données envoyées par le formulaire.
   {
      if($request->hasFile('photo')){
          $imgPath=$request->file('photo')->store('public/imgs');
      }else{
          $imgPath=null;
      }

       $data=new Enseignant;//Création d'une nouvelle instance de la classe RoomType, qui représente le modèle pour la table des types de chambre.
       $data->nom=$request->nom;
       $data->email=$request->email;
       $data->password=sha1($request->password);
       $data->mobile=$request->mobile;
       $data->role=$request->role;
       //dd($data->role);
       //dd($request->hasFile('photo'));
       $data->photo=str_replace('public/imgs/',"",$imgPath);
        //$data->photo=Storage::url($imgPath);
       $data->save();

       return redirect('admin/enseignant/create')->with('succès','un nouveau enseignant est ajouté');
       //'success' est la clé de la donnée de session, et 'Data has been added' est la valeur associée à cette clé.
    }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
      //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
      
      $data=Enseignant::find($id);   
      return view('Enseignant.edit',['data'=>$data]);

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
    if($request->hasFile('photo')){
        $imgPath=$request->file('photo')->store('public/imgs');
    }else{
        $imgPath=$request->prev_photo;
    }
      $data=Enseignant::find($id);
      $data->nom=$request->nom;
      $data->email=$request->email;
      $data->password=sha1($request->password);
      $data->mobile=$request->mobile;
      $data->role=$request->role;
      $data->photo=$imgPath;
      $data->save();

      return redirect('admin/enseignant/'.$id.'/edit')->with('succès', 'Les données ont été mises à jour');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    Enseignant::where('id',$id)->delete(); //supprime un enregistrement de la table Enseignant où la colonne id correspond à la valeur spécifiée $id
      return redirect('admin/enseignant')->with('succès', 'Les données ont été supprimées');
  }
}
