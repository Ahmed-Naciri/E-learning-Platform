<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Formation;

class QuizManageController extends Controller
{
    public function ManageQuiz()
    {
        $formations = Formation::all();
        return view('quiz.create', compact('formations'));
    }
    public function index()
    {
        // Récupérer tous les quiz depuis la base de données
        $formations=Formation::all();
        $quiz = Quiz::all();

        // Retourner la vue avec les données des quiz
        return view('quiz.QuizIndex', ['quiz'=>$quiz,'formations'=>$formations]);
    }

    


    public function createQuiz(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:quizzes,title',
            'description' => 'required|string',
            'QPicture' => 'nullable|image',
            'formation_id' => 'required|exists:formations,id',
        ]);

        if( $request->hasFile('QPicture') ){
            $imgPath=$request->file('QPicture')->store('public/imgs');
           // $data->QPicture=str_replace('public/imgs/',"",$imgPath);
           
        }else{
            $imgPath=null;
        }

        $quiz = Quiz::create([
            'title' => $request->title,
            'description' => $request->description,
            'QPicture' => str_replace('public/imgs/',"",$imgPath),
            'formation_id' => $request->formation_id,
        ]);

        session(['quiz_id' => $quiz->id]);

        return redirect()->route('question.show')->with('success', 'Quiz created successfully')->with('quiz_id', $quiz->id);
    }
    public function quiz()
    {
        $quiz=Quiz::all();
        return view('quiz.frontFormation',['quiz'=> $quiz]); 
    }

    //   ublic function quizzes($idFormation)
    //   
    //      $quiz=Quiz::where('formation_id', $idFormation)->get();

    //      return view('quiz.displayQuiz',compact('quiz')); 
    //   
   

    public function editQuiz($id)
    {
        $quiz = Quiz::find($id);
        $formations = Formation::all();
        return view('quiz.editQuiz', ['quiz'=>$quiz,'formations'=>$formations]);
    }

    // Mettre à jour le quiz
    public function updateQuiz(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|unique:quizzes,title,' . $id,
            'description' => 'required|string',
            'QPicture' => 'nullable|image',
            'formation_id' => 'required|exists:formations,id',
        ]);

        $quiz = Quiz::find($id);

        if( $request->hasFile('QPicture') ){
            $imgPath=$request->file('QPicture')->store('public/imgs');
           
        }else{
            $imgPath=null;
        }

        $quiz->title = $request->title;
        $quiz->description = $request->description;
        $quiz->formation_id = $request->formation_id;
        $quiz->QPicture=str_replace('public/imgs/',"",$imgPath);
        $quiz->save();

        return redirect('admin/quiz/index')->with('success', 'Quiz updated successfully');
    }

    // Supprimer le quiz
    public function deleteQuiz($id)
    {
        $quiz = Quiz::find($id);
        $quiz->delete();
        return redirect('admin/quiz/index')->with('success', 'Quiz deleted successfully');
    }

}
