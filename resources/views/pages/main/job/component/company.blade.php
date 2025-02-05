<div class="card shadow border-bottom-primary border-right-primary my-4">
    <div class="job_sumary">
        <div class="summery_header pb-1 pt-4">
            <h3>Company Details</h3>
        </div>
        <div class="job_content pt-3">
            <ul>
                <li>Name: <span>{{ $companyProfile['CP1'] ?? '' }}</span></li>
                <li>Location: <span>{{ $companyProfile['CP2'] ?? '' }}</span></li>
                <li>Website: <span>{{ $companyProfile['CP3'] ?? '' }}</span></li>
            </ul>
        </div>
    </div>
</div>