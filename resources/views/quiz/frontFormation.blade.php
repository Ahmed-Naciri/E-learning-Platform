@extends('frontlayout')
@section('Content')

 <!-- Carousel Start -->
 <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="img/carousel-1.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Best Online Courses</h5>
                                <h1 class="display-3 text-white animated slideInDown">The Best Online Learning Platform</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Vero elitr justo clita lorem. Ipsum dolor at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea sanctus eirmod elitr.</p>
                                <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="img/carousel-2.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Best Online Courses</h5>
                                <h1 class="display-3 text-white animated slideInDown">Get Educated Online From Your Home</h1>
                                <p class="fs-5 text-white mb-4 pb-2">Vero elitr justo clita lorem. Ipsum dolor at sed stet sit diam no. Kasd rebum ipsum et diam justo clita et kasd rebum sea sanctus eirmod elitr.</p>
                                <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a>
                                <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->
 <!-- Categories Start -->
 <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
                <h1 class="mb-5">Quizzes Categories par formations</h1>
            </div>
            <div class="row g-3">
           
                <div class="justify-content-center">
                    <div class="row g-3 ">
                    @foreach($quiz as $q)
                    
                    <div class="col-lg-4 col-md-6 col-sm-6 wow zoomIn" data-wow-delay="0.1s">
                       

                        <a class="position-relative d-block overflow-hidden" href="{{ route('display', ['quizId' => $q->id]) }}">
                            <img class="img-fluid" src="{{asset('storage/imgs/'.$q->QPicture)}}" alt="" width="550">
                            <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                <h5 class="m-0">{{$q->title}} </h5>
                                <small class="text-primary">{{DB::table('questions')->where('quiz_id', $q->id)->count() }} QUESTIONS</small>
                                <small class="text-primary"></small>
                            </div>
                          
                        </a> 

                           
                            

                            <div class="w-100 d-flex justify-content-center  bottom-0 start-0 mb-4">
                               <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 300px;">Read More</a>
                               <a href=" {{ route('display', ['quizId' => $q->id]) }} " class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 300px 30px 0;">Join Now</a>
                            </div>
                    <!-- 'front/'.$form->id.'/lessons'-->
                    </div>
                   @endforeach
                    
                    </div>
                </div>
               
            </div>
        </div>
    </div>
    <!-- Categories end -->

    

    @endsection