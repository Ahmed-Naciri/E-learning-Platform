@extends('layout')

@section('Content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">AJOUTER UNE QUESTION</h6>
        </div>
        <div class="card-body">
            @if(Session::has('success'))
                <p class="text-success"><h5>{{ session('success') }}</h5></p>
            @endif
            <div class="table-responsive">
                <form id="questionForm" method="POST" action="{{ route('createQuestion') }}">
                    @csrf
                    <input type="hidden" name="quiz_id" value="{{ session('quiz_id') }}">
                    <table class="table table-bordered">
                        <tr>
                            <th>Le titre de la question</th>
                            <td><input name="title" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Score</th>
                            <td><input name="score" type="number" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Réponse</th>
                            <td><input name="answer" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Choix 1</th>
                            <td><input name="option1" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Choix 2</th>
                            <td><input name="option2" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Choix 3</th>
                            <td><input name="option3" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <th>Choix 4</th>
                            <td><input name="option4" type="text" class="form-control" required/></td>
                        </tr>
                        <tr>
                            <td colspan="2">
                            <button type="button" id="addQuestionBtn"  class="btn btn-primary">Add Question</button>
                            <a href="/admin/quiz/create"><button type="button" onclick="checkAndCreateExam()"  class="btn btn-primary">Create Quiz</button></a>                            
                        </td>
                            
                        </tr>
                        
                        

                        
                     
                    </table>
                    

                            

                        </form>
                                             
                        <script>
                            let questionCount = 0;
                            document.getElementById('addQuestionBtn').addEventListener('click', function() {
                                event.preventDefault();// Empêche la soumission par défaut du formulaire
                                questionCount++;
                                // Envoyer les données du formulaire en arrière-plan
                                // Récupère les données du formulaire
                                let formData = new FormData(document.getElementById('questionForm'));

                                // Envoie les données du formulaire en utilisant fetch
                                fetch('{{ route('createQuestion') }}', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {

                                        alert('Question added successfuly');

                                        document.getElementById('questionForm').reset();
                                    })
                                    .catch(error => {

                                        console.error('Erreur:', error);
                                        alert('Question added successfuly');
                                        document.getElementById('questionForm').reset();
                                    });
                            });
                            function checkAndCreateExam() {
                                
                                    // Perform exam creation
                                    alert('Quiz created successfully');
                                    
                                
                            }
                        </script>
            </div>
        </div>
    </div>
</div>
@endsection
