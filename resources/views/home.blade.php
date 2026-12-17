<!DOCTYPE html>
<html lang="en">

<head>
 
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Website</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header>
        <h1>Find Your Dream Job</h1>
        <nav>
          <button>Post Job</button>
        
        </nav>
    </header>

    <main>
       
         <section style="border: 2px dashed blue; padding: 10px;">
        
            <div class="job_container" ></div> 
                @if($jobs -> isNotEmpty())
                    @foreach ($jobs as $job )
                        <div class="job_list">
                            <h2 class="job_title">{{$job->role_name}}</h2>
                            // remove html tag and limit the descritp to 20 words 
                            <p class="job_description">{{Str::words(strip_tags($job->role_description),$word=20)}}</p>
                            <h3 class="job_type">{{$job->role_type}}</h3>
                            <div class="job_details">
                                 <i class="fa fa-map-marker"></i>
                                 <span class="job_location">{{$job->role_location}}</span>
                                 <i class="fa-solid fa-money-check-dollar"></i>
                                 <span class="job_salary">{{$job->role_salary}}</span>
                                 <span class="job_level">{{$job->role_level}}</span>
                                 <span class="job_setting">{{$job->role_settings}}</span>

                            </div>
                            <i class="fa-solid fa-calendar"></i>
                            <span class="job_created"> {{$job->created_at}} ago</span>
                            <button>apply</button>
                        </div>

                   
                    
                    @endforeach
                @endif
            </div>
        </section>
    
       
    </main>

    <footer>
        <p>&copy; 2026 My Website</p>
    </footer>



</body>
</html>