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
    <style>
        ```css
/* =========================
   GLOBAL
========================= */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Segoe UI', sans-serif;
    background: #f7f8fa;
    color: #252a34;
    line-height: 1.6;
}

button {
    font-family: inherit;
    cursor: pointer;
}

/* =========================
   HEADER
========================= */
header {
    background: #222831;
    color: #fff;
    min-height: 76px;
    padding: 0 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header h1 {
    font-size: 21px;
    font-weight: 650;
    letter-spacing: -0.6px;
}

header nav {
    display: flex;
    gap: 12px;
}

header nav button {
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    border: 1px solid #505966;
    background: transparent;
    color: #fff;
    transition: 0.2s;
}

header nav button:hover {
    background: #3a424e;
}

header nav button:first-child {
    background: #fff;
    color: #222831;
    border-color: #fff;
}

header nav button:first-child:hover {
    background: #e5e7eb;
}

/* =========================
   HERO / SEARCH SECTION
========================= */
.hero {
    background: #222831;
    color: white;
    text-align: center;
    padding: 75px 20px 95px;
}

.hero h2 {
    font-size: clamp(30px, 4vw, 45px);
    font-weight: 700;
    letter-spacing: -1.5px;
    margin-bottom: 12px;
}

.hero p {
    font-size: 15px;
    color: #aeb6c2;
    margin-bottom: 32px;
}

.search_container {
    max-width: 680px;
    margin: auto;
    background: white;
    padding: 7px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.search_container input {
    flex: 1;
    min-width: 0;
    border: none;
    outline: none;
    padding: 13px 15px;
    font-size: 14px;
    color: #252a34;
}

.search_container button {
    background: #303946;
    color: white;
    border: none;
    padding: 13px 24px;
    border-radius: 6px;
    font-weight: 600;
    transition: 0.2s;
}

.search_container button:hover {
    background: #485464;
}

/* =========================
   MAIN JOB SECTION
========================= */
main {
    max-width: 1150px;
    margin: 55px auto;
    padding: 0 25px;
}

.section_heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.section_heading h2 {
    font-size: 23px;
    letter-spacing: -0.5px;
    color: #252a34;
}

.section_heading p {
    color: #8b929e;
    font-size: 13px;
}

/* =========================
   JOB GRID
========================= */
.job_container {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

/* =========================
   JOB CARD
========================= */
.job_list {
    background: #fff;
    border: 1px solid #e6e9ed;
    border-radius: 10px;
    padding: 25px;
    transition: 0.25s ease;
}

.job_list:hover {
    border-color: #b9c0ca;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.045);
}

.job_title {
    font-size: 19px;
    font-weight: 650;
    color: #252a34;
    margin-bottom: 9px;
}

.job_description {
    font-size: 13px;
    color: #858d99;
    line-height: 1.7;
    margin-bottom: 18px;
}

/* Job type */
.job_type {
    display: inline-block;
    background: #f0f2f5;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 5px;
    margin-bottom: 18px;
}

/* =========================
   JOB METADATA
========================= */
.job_details {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px 17px;
    padding-top: 15px;
    border-top: 1px solid #f0f1f3;
    margin-bottom: 15px;
}

.job_details i {
    color: #9098a5;
    font-size: 13px;
}

.job_details span {
    color: #687180;
    font-size: 12px;
}

.job_salary {
    font-weight: 700;
    color: #303946 !important;
}

.job_level,
.job_setting {
    background: #f5f6f8;
    padding: 4px 8px;
    border-radius: 4px;
}

/* =========================
   CREATED DATE
========================= */
.job_created {
    color: #a0a6b0;
    font-size: 11px;
}

/* =========================
   APPLY BUTTON
========================= */
.job_list > div:last-child {
    margin-top: 18px;
}

.job_list button {
    width: 100%;
    padding: 11px;
    background: #303946;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s;
}

.job_list button:hover {
    background: #485464;
}

/* =========================
   EMPTY STATE
========================= */
.empty_jobs {
    text-align: center;
    padding: 60px 20px;
    color: #8b929e;
}

/* =========================
   FOOTER
========================= */
footer {
    margin-top: 80px;
    padding: 25px;
    background: #222831;
    color: #aeb6c2;
    text-align: center;
    font-size: 12px;
}

/* =========================
   RESPONSIVE
========================= */
@media (max-width: 750px) {
    header {
        padding: 15px 5%;
    }

    header h1 {
        font-size: 17px;
    }

    header nav {
        gap: 6px;
    }

    header nav button {
        padding: 9px 12px;
        font-size: 11px;
    }

    .hero {
        padding: 55px 18px 70px;
    }

    .job_container {
        grid-template-columns: 1fr;
    }

    main {
        margin-top: 35px;
    }
}

@media (max-width: 430px) {
    .search_container {
        flex-direction: column;
        background: transparent;
        box-shadow: none;
    }

    .search_container input,
    .search_container button {
        width: 100%;
        border-radius: 6px;
    }
}
```
    </style>

    <header>
        <h1>Find Your Dream Job</h1>
        <nav>
          <a href="{{route('create_job')}}"><button> Post Job</button></a>
          
        </nav>
    </header>

    <main>
       
         <section >
        
            <div class="job_container" ></div> 
                @if($jobs -> isNotEmpty())
                    @foreach ($jobs as $job )
                        <div class="job_list">
                            <h2 class="job_title">{{$job->role_name}}</h2>
                            <!-- // remove html tag and limit the descritp to 20 words  -->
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
                            <div>
                           <a href="{{ route('application', ['role_id' => $job->id]) }}"><button>apply</button></a> 
                                
                            </div>
                            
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