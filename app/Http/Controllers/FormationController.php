<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enseignant;
use App\Models\Formation;


class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Formation::all(); //all():récupère tous les enregistrements de la table de base de données correspondante au modèle Formation.
        return view('formation.index',['data'=>$data]); //La variable $data contient les enregistrements récupérés du modèle 'Formation'
    }
    
    public function indexvalider()
    {
        $data=Formation::all(); //all():récupère tous les enregistrements de la table de base de données correspondante au modèle Formation.
        return view('formation.validerformation',['data'=>$data]); //La variable $data contient les enregistrements récupérés du modèle 'Formation'
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $enseignant=Enseignant::all();
        return view('formation.create',['enseignant'=> $enseignant]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if( $request->hasFile('photo') ){
            $imgPath=$request->file('photo')->store('public/imgs');
           
        }else{
            $imgPath=null;
        }
    
        $data=new Formation;
        $data->enseignant_id=$request->rt_id;
        $data->title=$request->title;
        $data->detail=$request->detail;
        $data->status=$request->status;
         //dd($request->hasFile('photo'));
        $data->photo=str_replace('public/imgs/',"",$imgPath);
        $data->save();
        
        return redirect('admin/formations/create')->with('succès','une nouvelle formation est ajouté');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $enseignants=Enseignant::all();
        $data=formation::find($id);   
        return view('formation.show',['data'=>$data,'enseignant'=>$enseignants]);

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $enseignants=Enseignant::all();
        $data=Formation::find($id);   
        return view('formation.edit',['data'=>$data,'enseignants'=>$enseignants]);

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

        $data=Formation::find($id);
        $data->enseignant_id=$request->rt_id;
        $data->title=$request->title;
        $data->detail=$request->detail;
        $data->status=$request->status;
       // dd($request->hasFile('photo'));
        $data->photo=str_replace('public/imgs/',"",$imgPath);
        $data->save();

        return redirect('admin/formations/'.$id.'/edit')->with('succès', 'Les données ont été mises à jour');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Formation::where('id',$id)->delete();
        return redirect('admin/formations')->with('succès', 'Les données ont été supprimées');
    }

    public function valider( $id)
    {
        

        $data=Formation::find($id);
        $data->status=1;
        $data->save();

        return redirect('admin/formations')->with('succès', 'Les données ont été valider');
    }
}

