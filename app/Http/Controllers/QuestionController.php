<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Option;
use App\Models\Quiz;
use Illuminate\Support\Facades\Session;
use PDF; // Assuming you have installed barryvdh/laravel-dompdf


class QuestionController extends Controller
{
    public function show()
    {
        return view('quiz.createQuestion');
    }

    public function index($id)
    {
        // Récupérer tous les quiz depuis la base de données
        $quiz = Quiz::find($id);
        $questions=Question::all();

        // Retourner la vue avec les données des quiz
        return view('quiz.QuestionIndex', ['quiz'=>$quiz,'questions'=>$questions]);
    }


    public function createQuestion(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'score' => 'required|integer|min:1',
            'answer' => 'required|string',
            'quiz_id' => 'required|exists:quizzes,id',
            'option1' => 'required|string',
            'option2' => 'required|string',
            'option3' => 'required|string',
            'option4' => 'required|string',
        ]);

        $quiz_id = $request->quiz_id ?? Quiz::latest()->value('id');

        $question = Question::create([
            'title' => $request->title,
            'score' => $request->score,
            'answer' => $request->answer,
            'quiz_id' => $request->quiz_id,
        ]);

        for ($i = 1; $i <= 4; $i++) {
            Option::create([
                'option' => $request->input('option' . $i),
                'question_id' => $question->id,
            ]);
        }

        
        return redirect()->route('question.show')->with('success', 'Question created successfully')->with('question_id', $question->id);
        
    }

    public function countQuestions($id){
        $quiz = Quiz::find($id);
        $questionCount = question::where('quiz_id', $id)->count();

        return response()->json(['count' => $questionCount]);
    }

    public function displayQuiz($quizId)
{
    
    $quiz = Quiz::with('questions.options')->find($quizId);
    
    return view('quiz.display', compact('quiz'));
}

public function submitQuiz(Request $request, $quizId)
{
    $quiz = Quiz::with('questions.options')->find($quizId);
    $results = [];
    $score = 0;

    foreach ($quiz->questions as $question) {
        $selectedOption = $request->input('question_' . $question->id);
        $isCorrect = $selectedOption == $question->answer;
        if ($isCorrect) {
            $score += $question->score;
        }

        $results[] = [
            'question' => $question,
            'selectedOption' => $selectedOption,
            'isCorrect' => $isCorrect
        ];
    }
    $successRate = ($score / $quiz->questions->sum('score')) * 100;
        $showCertificateButton = $successRate >= 80;

        $apprenantNom = Session::get('apprenantNom');

    return view('quiz.results', compact('quiz', 'results', 'score', 'showCertificateButton', 'apprenantNom'));
}

public function generateCertificate($quizId)
{
    ini_set('max_execution_time', 300); 

    $quiz = Quiz::find($quizId);
    $apprenantNom = Session::get('apprenantNom');

    $data = [
        'apprenantNom' => $apprenantNom,
        'quizTitle' => $quiz->title,
        'date' => now()->format('d/m/Y'),
        // Include other certificate details as needed
    ];

    $pdf = PDF::loadView('certificate', $data);

    return $pdf->download('certificat.pdf');
}


public function editQuestion($id)
{
    $question = Question::with('options')->find($id);
   // dd( $question);
    return view('quiz.editQuestion', compact('question'));
}

// Mettre à jour la question
public function updateQuestion(Request $request, $id)
{
    $request->validate([
        'title' => 'required|string',
        'score' => 'required|integer|min:1',
        'answer' => 'required|string',
        'option1' => 'required|string',
        'option2' => 'required|string',
        'option3' => 'required|string',
        'option4' => 'required|string',
    ]);

    // Trouver la question
    $question = Question::find($id);


    // Mettre à jour les détails de la question
    $question->title = $request->title;
    $question->score = $request->score;
    $question->answer = $request->answer;
    $question->save();

    // Mettre à jour les options existantes ou créer de nouvelles options
    $options = [
        $request->option1,
        $request->option2,
        $request->option3,
        $request->option4,
    ];

    $existingOptions = $question->options;

    foreach ($options as $index => $optionText) {
        if (isset($existingOptions[$index])) {
            // Mettre à jour l'option existante
            $existingOptions[$index]->option = $optionText;
            $existingOptions[$index]->save();
        } else {
            // Créer une nouvelle option
            Option::create([
                'option' => $optionText,
                'question_id' => $question->id,
            ]);
        }
    }

    

    return redirect('admin/quiz/index')->with('success', 'Question updated successfully');
}

// Supprimer la question
public function deleteQuestion($id)
{
    question::where('id',$id)->delete();
    return redirect('admin/quiz/index')->with('success', 'Question deleted successfully');
}

}
