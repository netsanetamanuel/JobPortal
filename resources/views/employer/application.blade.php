
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>JobFinder | Application</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        /* GLOBAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f7fb;
            color: #172033;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* HEADER */
        header {
            background: white;
            padding: 20px 8%;
            border-bottom: 1px solid #e5eaf2;
        }

        header h1 {
            color: #2563eb;
            font-size: 23px;
            font-weight: 800;
        }

        header h1 i {
            margin-right: 7px;
        }
        .application-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.application-header .brand {
    text-decoration: none;
}

.application-header .page_nav a {
    color: #2563eb;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.application-header .page_nav a:hover {
    color: #1d4ed8;
}

        /* MAIN */
        main {
            max-width: 680px;
            margin: 45px auto;
            padding: 0 20px;
        }

        /* FORM */
        .application_form {
            background: white;
            padding: 35px;
            border: 1px solid #e5eaf2;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(23,32,51,0.04);
        }

        .application_form h2 {
            font-size: 23px;
            font-weight: 750;
            color: #172033;
            margin-bottom: 8px;
        }

        .application_form h2::after {
            content: "";
            display: block;
            width: 45px;
            height: 3px;
            background: #2563eb;
            border-radius: 5px;
            margin-top: 12px;
            margin-bottom: 25px;
        }

        /* FORM FIELDS */
        .form_group {
            margin-bottom: 22px;
        }

        .form_group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form_group input,
        .form_group textarea {
            display: block;
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            background: #f8fafc;
            color: #172033;
            outline: none;
            transition: 0.2s ease;
        }

        .form_group input::placeholder,
        .form_group textarea::placeholder {
            color: #a0aabb;
        }

        .form_group input:focus,
        .form_group textarea:focus {
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.09);
        }

        .form_group textarea {
            resize: vertical;
            min-height: 140px;
            line-height: 1.7;
        }

        /* FILE UPLOAD */
        .form_group input[type="file"] {
            background: #f8fafc;
            padding: 11px;
            cursor: pointer;
        }

        .form_group input[type="file"]::file-selector-button {
            background: #eaf1ff;
            color: #2563eb;
            border: none;
            padding: 9px 13px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
            margin-right: 12px;
            cursor: pointer;
        }

        .form_group input[type="file"]::file-selector-button:hover {
            background: #dbeafe;
        }

        /* SUBMIT BUTTON */
        .submit_application {
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            padding: 14px 20px;
            font-size: 14px;
            font-weight: 600;
            border-radius: 7px;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .submit_application:hover {
            background: #1d4ed8;
            box-shadow: 0 5px 15px rgba(37,99,235,0.18);
        }

        .submit_application:active {
            transform: scale(0.99);
        }

        /* SESSION MESSAGE */
        .application_message {
            margin-top: 20px;
            padding: 13px 16px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 7px;
            color: #1d4ed8;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {

            header {
                padding: 18px 20px;
            }

            header h1 {
                font-size: 20px;
            }

            main {
                margin: 25px auto;
            }

            .application_form {
                padding: 23px 19px;
            }

            .application_form h2 {
                font-size: 20px;
            }

        }
    </style>
</head>

<body>

  <header class="application-header">

    <a href="{{ route('home') }}" class="brand">
        <h1><i class="fa fa-briefcase"></i> JobFinder</h1>
    </a>

    <nav class="page_nav">
        <a href="{{ route('home') }}">
            <i class="fa fa-home"></i> Home
        </a>
    </nav>

</header>

    <main>

        <form
            action="{{ route('application.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="application_form"
        >

            @csrf

            <h2>Apply for this Job</h2>

            <div class="form_group">

                <input
                    type="hidden"
                    name="role_id"
                    value="{{ $job->id }}"
                >

                <label for="user_name">Full Name</label>

                <input
                    type="text"
                    id="user_name"
                    name="user_name"
                    placeholder="Enter your full name"
                    required
                >

            </div>

            <div class="form_group">

                <label for="user_email">Email Address</label>

                <input
                    type="email"
                    id="user_email"
                    name="user_email"
                    placeholder="Enter your email"
                    required
                >

            </div>

            <div class="form_group">

                <label for="letter_txt">Application Letter</label>

                <textarea
                    id="letter_txt"
                    name="letter_txt"
                    rows="6"
                    placeholder="Tell us why you are suitable for this position..."
                    required
                ></textarea>

            </div>

            <div class="form_group">

                <label for="resume_file">Upload Resume (PDF)</label>

                <input
                    type="file"
                    id="resume_file"
                    name="resume_file"
                    accept=".pdf"
                    required
                >

            </div>

            <button type="submit" class="submit_application">
                Submit Application
            </button>

        </form>

        @if(Session::has('msg'))
            <p class="application_message">
                {{ Session::get('msg') }}
            </p>
        @endif

    </main>

</body>
</html>
