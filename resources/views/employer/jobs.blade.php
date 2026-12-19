  <style>
    ```css
/* =========================
   ADMIN PAGE
========================= */

.admin_page {
    max-width: 1150px;
    margin: 55px auto;
    padding: 0 25px;
    color: #252a34;
}

/* HEADER */

.admin_header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
}

.admin_label {
    color: #9299a5;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.5px;
}

.admin_header h2 {
    font-size: 30px;
    letter-spacing: -1px;
    margin: 5px 0;
}

.admin_header p {
    color: #89919d;
    font-size: 14px;
}

/* ADD JOB */

.add_job_btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: #252a34;
    color: white;
    padding: 12px 18px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s;
}

.add_job_btn:hover {
    background: #424b59;
}

/* =========================
   STATISTICS
========================= */

.admin_stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 45px;
}

.stat_card {
    background: white;
    border: 1px solid #e6e9ed;
    border-radius: 9px;
    padding: 22px;
}

.stat_card span {
    color: #89919d;
    font-size: 12px;
}

.stat_card h3 {
    margin-top: 8px;
    font-size: 25px;
    font-weight: 650;
}

/* =========================
   MANAGEMENT HEADING
========================= */

.management_heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.management_heading h3 {
    font-size: 19px;
}

.management_heading span {
    color: #9299a5;
    font-size: 12px;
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
    border: 1px solid #e5e8ec;
    border-radius: 10px;
    padding: 23px;
    transition: 0.25s ease;
}

.job_list:hover {
    border-color: #c7cdd5;
    box-shadow: 0 8px 25px rgba(0,0,0,0.04);
    transform: translateY(-2px);
}

/* CARD TOP */

.job_card_top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}

.job_reference {
    font-size: 10px;
    font-weight: 700;
    color: #9ba2ad;
    letter-spacing: 1px;
}

.job_title {
    font-size: 19px;
    font-weight: 650;
    margin: 5px 0;
}

.job_company {
    color: #89919d;
    font-size: 13px;
}

.job_type {
    background: #f0f2f5;
    color: #515d6d;
    padding: 5px 9px;
    border-radius: 5px;
    font-size: 10px;
    white-space: nowrap;
}

/* DESCRIPTION */

.job_description {
    color: #818a97;
    font-size: 13px;
    line-height: 1.7;
    margin: 18px 0;
}

/* DETAILS */

.job_details {
    display: flex;
    flex-wrap: wrap;
    gap: 12px 16px;
    padding: 15px 0;
    border-top: 1px solid #f0f1f3;
    border-bottom: 1px solid #f0f1f3;
}

.job_details span {
    font-size: 11px;
    color: #697382;
}

.job_details i {
    color: #9ba3af;
    margin-right: 4px;
}

/* =========================
   CARD BOTTOM
========================= */

.job_card_bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 18px;
}

.job_created {
    color: #9ba2ad;
    font-size: 11px;
}

.admin_actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.admin_actions form {
    margin: 0;
    padding: 0;
    border: none;
    background: transparent;
    box-shadow: none;
}

/* EDIT BUTTON */

.edit_btn,
.delete_btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
}

.edit_btn {
    background: #f1f3f5;
    border: 1px solid #e4e7eb;
    color: #374151;
}

.edit_btn:hover {
    background: #e5e7eb;
}

/* DELETE BUTTON */

.delete_btn {
    background: #fff5f5;
    border: 1px solid #fee2e2;
    color: #dc5555;
    cursor: pointer;
}

.delete_btn:hover {
    background: #fee2e2;
}

/* =========================
   EMPTY STATE
========================= */

.empty_jobs {
    grid-column: 1 / -1;
    text-align: center;
    padding: 65px 20px;
    background: white;
    border: 1px dashed #dce1e7;
    border-radius: 10px;
}

.empty_jobs i {
    font-size: 30px;
    color: #a3aab5;
    margin-bottom: 15px;
}

.empty_jobs h3 {
    font-size: 17px;
}

.empty_jobs p {
    color: #9299a5;
    font-size: 13px;
    margin-top: 5px;
}

/* =========================
   RESPONSIVE
========================= */

@media (max-width: 800px) {

    .job_container {
        grid-template-columns: 1fr;
    }

    .admin_header {
        align-items: flex-start;
        gap: 20px;
    }

    .job_card_bottom {
        flex-wrap: wrap;
    }
}

@media (max-width: 500px) {

    .admin_page {
        padding: 0 15px;
    }

    .admin_header {
        flex-direction: column;
    }

    .admin_stats {
        grid-template-columns: 1fr;
    }

    .management_heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .job_card_top {
        flex-direction: column;
    }

    .job_card_bottom {
        flex-direction: column;
        align-items: flex-start;
    }
}
```
  </style>
  
  <h2>Manage Jobs</h2>
  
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
                            <span class="job_created">  {{ $job->created_at->format('Y-m-d') }}</span>
                            <button class="edit_btn">edit</button>
                            <button class="delete_btn">delete</button>
                        </div>

                   
                    
                    @endforeach
                @endif
            </div>
        </section>