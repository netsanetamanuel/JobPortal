<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application</title>

</head>
<body>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #e5e5e5;
        color: #222;
        line-height: 1.6;
    }

    header {
        background-color: #222;
        color: #fff;
        padding: 25px 8%;
    }

    header h1 {
        font-size: 24px;
        font-weight: 500;
    }

    main {
        max-width: 650px;
        margin: 50px auto;
        padding: 0 20px;
    }

    form {
        background-color: #fff;
        padding: 30px;
        border: 1px solid #ccc;
        border-radius: 5px;
    }

    form h2 {
        font-size: 22px;
        margin-bottom: 25px;
        color: #222;
    }

    form div {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    input,
    textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
        font-family: inherit;
        background-color: #fafafa;
        color: #222;
        outline: none;
    }

    input:focus,
    textarea:focus {
        border-color: #555;
        background-color: #fff;
    }

    textarea {
        resize: vertical;
    }

    input[type="file"] {
        background-color: #f5f5f5;
    }

    button {
        background-color: #222;
        color: #fff;
        border: none;
        padding: 12px 22px;
        font-size: 14px;
        cursor: pointer;
        border-radius: 3px;
    }

    button:hover {
        background-color: #444;
    }

    @media (max-width: 600px) {
        main {
            margin: 25px auto;
        }

        form {
            padding: 20px;
        }

        header {
            padding: 20px;
        }
    }
</style>

  <header>
    <h1>Application Form</h1>
  </header>

  <main>
        <!-- applications
         form  -->
       
        
<form action="{{ route('application.store') }}" method="POST"  enctype="multipart/form-data">

    @csrf

    <h2>Apply for this Job</h2>

    <div>
     <input type="hidden" name="role_id" value="{{ $job->id }}">   <!--// send the job id in hidden to db -->
        <label for="user_name">Full Name</label>
        <input type="text" id="user_name" name="user_name"placeholder="Enter your full name" required>
    </div>

    <div>
        <label for="user_email">Email Address</label>
        <input type="email"  id="user_email" name="user_email" placeholder="Enter your email" required>
    </div>

    <div>
        <label for="letter_txt">Application Letter</label>
        <textarea id="letter_txt" name="letter_txt" rows="6" placeholder="Tell us why you are suitable for this position..."required></textarea>
    </div>

    <div>
        <label for="resume_file">Upload Resume (PDF)</label>
        <input type="file" id="resume_file" name="resume_file" accept=".pdf" required>
    </div>

    <button type="submit">Submit Application</button>

</form>
@if(Session::has('msg'))
    <p>{{ Session::get('msg') }}</p>
@endif
  </main>

    
</body>
</html>

