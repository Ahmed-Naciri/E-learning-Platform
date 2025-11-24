<?php

namespace App\Http\Controllers;
use App\Models\Cour;
use App\Models\Formation;

use Illuminate\Http\Request;

class CourController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data=Cour::all(); //all():récupère tous les enregistrements de la table de base de données correspondante au modèle Formation.
        return view('cour.index',['data'=>$data]); //La variable $data contient les enregistrements récupérés du modèle 'Formation'
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $formation=formation::all();
        return view('cour.create',['formation'=> $formation]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $videoPath = $request->file('video')->store('public/videos');


        $data=new Cour;
        $data->formation_id=$request->rt_id;
        $data->title=$request->title;
        $data->detail=$request->detail;
        $data->video=str_replace('public/videos',"",$videoPath);
        $data->save();
        
        return redirect('admin/cours/create')->with('succès','un nouveau cour est ajouté');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $formations=Formation::all();
        $data=Cour::find($id);   
        return view('Cour.show',['data'=>$data,'formation'=>$formations]);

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
        $data=Cour::find($id);   
        return view('cour.edit',['data'=>$data,'formations'=>$formations]);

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
        if($request->hasFile('video')){
             $videoPath = $request->file('video')->store('public/videos');
        }else{
            $videoPath=$request->prev_video;
        }

        $data=Cour::find($id);
        $data->formation_id=$request->rt_id;
        $data->title=$request->title;
        $data->detail=$request->detail;
        $data->video=str_replace('public/videos',"",$videoPath);
        $data->save();

        return redirect('admin/cours/'.$id.'/edit')->with('succès', 'Les données ont été mises à jour');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Cour::where('id',$id)->delete();
        return redirect('admin/cours')->with('succès', 'Les données ont été supprimées');
    }


    public function courses()
    {
        $formations=Formation::all();
        return view('frontcour',['formations'=> $formations]); 
    }



    public function lessons()
    {
        //$formations=Formation::find($id);
        $formations=Formation::all();
        $data=Cour::all();
       // dd($formations->title);
        return view('frontlesson',['formations'=> $formations,'data'=>$data]); 
    }

}
